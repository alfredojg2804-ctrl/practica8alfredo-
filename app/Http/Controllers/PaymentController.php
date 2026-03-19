<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Dompdf\Dompdf;
use Dompdf\Options;
use App\Services\ReceiptPrinter;

class PaymentController extends Controller
{
    public function showCheckout()
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()
                ->back()
                ->with('error', 'Tu carrito esta vacio.');
        }

        $total = $this->cartTotal($cart);

        return view('payments.checkout', [
            'cart' => $cart,
            'total' => $total,
        ]);
    }

    public function process(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|in:bank_reference,stripe,paypal',
        ]);

        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()
                ->route('welcome')
                ->with('error', 'Tu carrito esta vacio.');
        }

        $method = $request->payment_method;
        $currency = $method === 'paypal'
            ? strtoupper((string) config('services.paypal.currency', 'USD'))
            : strtoupper((string) config('services.stripe.currency', 'USD'));

        $payment = Payment::create([
            'user_id' => auth()->id(),
            'method' => $method,
            'amount' => $this->cartTotal($cart),
            'currency' => $currency,
            'status' => 'pending',
            'cart_snapshot' => $cart,
        ]);

        return match ($method) {
            'bank_reference' => $this->processBankReference($payment),
            'stripe' => $this->processStripe($payment),
            'paypal' => $this->processPayPal($payment),
        };
    }

    public function success(Request $request, Payment $payment)
    {
        if ($payment->user_id !== auth()->id()) {
            abort(403);
        }

        if ($payment->method === 'stripe' && $payment->status !== 'paid') {
            $sessionId = (string) $request->query('gateway_session_id');
            if ($sessionId !== '') {
                $this->verifyStripeSession($payment, $sessionId);
            }
        }

        $payment->refresh();

        if ($payment->status === 'paid') {
            return $this->receipt($payment);
        }

        return view('payments.result', [
            'payment' => $payment,
            'title' => 'Resultado del pago',
        ]);
    }

    public function cancel(Payment $payment)
    {
        if ($payment->user_id !== auth()->id()) {
            abort(403);
        }

        if ($payment->status === 'pending') {
            $payment->update(['status' => 'cancelled']);
        }

        return view('payments.result', [
            'payment' => $payment->fresh(),
            'title' => 'Pago cancelado',
        ]);
    }

    public function paypalReturn(Request $request, Payment $payment)
    {
        if ($payment->user_id !== auth()->id()) {
            abort(403);
        }

        $token = (string) $request->query('token');
        if ($token === '') {
            return redirect()
                ->route('payments.cancel', $payment)
                ->with('error', 'No se recibio el token de PayPal.');
        }

        $captured = $this->capturePayPalOrder($payment, $token);

        return redirect()->route($captured ? 'payments.success' : 'payments.cancel', $payment);
    }

    protected function processBankReference(Payment $payment)
    {
        $reference = 'REF-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(6));

        $payment->update([
            'reference' => $reference,
            'status' => 'awaiting_bank_transfer',
        ]);

        session()->forget('cart');

        return view('payments.result', [
            'payment' => $payment->fresh(),
            'title' => 'Referencia bancaria generada',
        ]);
    }

    protected function processStripe(Payment $payment)
    {
        $secretKey = (string) config('services.stripe.secret');
        if ($secretKey === '') {
            return redirect()
                ->route('payments.checkout')
                ->with('error', 'Falta configurar STRIPE_SECRET en el archivo .env.');
        }

        $lineItems = [];
        $index = 0;
        foreach ($payment->cart_snapshot as $item) {
            $lineItems["line_items[$index][price_data][currency]"] = strtolower((string) config('services.stripe.currency', 'usd'));
            $lineItems["line_items[$index][price_data][product_data][name]"] = $item['name'];
            $lineItems["line_items[$index][price_data][unit_amount]"] = (int) round(((float) $item['price']) * 100);
            $lineItems["line_items[$index][quantity]"] = (int) $item['quantity'];
            $index++;
        }

        $response = Http::asForm()
            ->withToken($secretKey)
            ->post('https://api.stripe.com/v1/checkout/sessions', array_merge($lineItems, [
                'mode' => 'payment',
                'success_url' => route('payments.success', $payment) . '?gateway_session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('payments.cancel', $payment),
                'metadata[payment_id]' => (string) $payment->id,
            ]));

        if ($response->failed()) {
            $payment->update([
                'status' => 'failed',
                'gateway_response' => $response->json(),
            ]);

            return redirect()
                ->route('payments.checkout')
                ->with('error', 'No se pudo iniciar el pago con Stripe.');
        }

        $data = $response->json();
        $payment->update([
            'gateway_id' => $data['id'] ?? null,
            'gateway_response' => $data,
        ]);

        return redirect()->away($data['url']);
    }

    protected function verifyStripeSession(Payment $payment, string $sessionId): void
    {
        $secretKey = (string) config('services.stripe.secret');
        if ($secretKey === '') {
            return;
        }

        $response = Http::withToken($secretKey)
            ->get('https://api.stripe.com/v1/checkout/sessions/' . $sessionId);

        if ($response->failed()) {
            return;
        }

        $session = $response->json();
        $metadataPaymentId = (string) ($session['metadata']['payment_id'] ?? '');
        $expectedAmount = (int) round(((float) $payment->amount) * 100);
        $amountMatches = ((int) ($session['amount_total'] ?? -1)) === $expectedAmount;
        $currencyMatches = strtoupper((string) ($session['currency'] ?? '')) === strtoupper((string) $payment->currency);
        $isPaid = ($session['payment_status'] ?? null) === 'paid';

        if ($isPaid && $metadataPaymentId === (string) $payment->id && $amountMatches && $currencyMatches) {
            $payment->update([
                'status' => 'paid',
                'reference' => $session['payment_intent'] ?? $sessionId,
                'gateway_id' => $sessionId,
                'gateway_response' => $session,
            ]);

            session()->forget('cart');
        }
    }

    protected function processPayPal(Payment $payment)
    {
        $accessToken = $this->getPayPalAccessToken();
        if (!$accessToken) {
            return redirect()
                ->route('payments.checkout')
                ->with('error', 'No se pudo autenticar con PayPal. Verifica las credenciales en .env.');
        }

        $currency = strtoupper((string) config('services.paypal.currency', 'USD'));
        $amount = number_format((float) $payment->amount, 2, '.', '');

        $response = Http::withToken($accessToken)
            ->post($this->payPalBaseUrl() . '/v2/checkout/orders', [
                'intent' => 'CAPTURE',
                'purchase_units' => [
                    [
                        'reference_id' => 'PAYMENT-' . $payment->id,
                        'amount' => [
                            'currency_code' => $currency,
                            'value' => $amount,
                        ],
                    ],
                ],
                'application_context' => [
                    'return_url' => route('payments.paypal.return', $payment),
                    'cancel_url' => route('payments.cancel', $payment),
                    'landing_page' => 'LOGIN',
                    'user_action' => 'PAY_NOW',
                ],
            ]);

        if ($response->failed()) {
            $payment->update([
                'status' => 'failed',
                'gateway_response' => $response->json(),
            ]);

            return redirect()
                ->route('payments.checkout')
                ->with('error', 'No se pudo crear la orden de PayPal.');
        }

        $data = $response->json();
        $approveUrl = collect($data['links'] ?? [])->firstWhere('rel', 'approve')['href'] ?? null;

        if (!$approveUrl) {
            $payment->update([
                'status' => 'failed',
                'gateway_response' => $data,
            ]);

            return redirect()
                ->route('payments.checkout')
                ->with('error', 'PayPal no devolvio una URL de aprobacion.');
        }

        $payment->update([
            'gateway_id' => $data['id'] ?? null,
            'gateway_response' => $data,
        ]);

        return redirect()->away($approveUrl);
    }

    protected function capturePayPalOrder(Payment $payment, string $orderId): bool
    {
        if ($payment->gateway_id && $payment->gateway_id !== $orderId) {
            return false;
        }

        $accessToken = $this->getPayPalAccessToken();
        if (!$accessToken) {
            return false;
        }

        $response = Http::withToken($accessToken)
            ->post($this->payPalBaseUrl() . '/v2/checkout/orders/' . $orderId . '/capture');

        if ($response->failed()) {
            $payment->update([
                'status' => 'failed',
                'gateway_response' => $response->json(),
            ]);

            return false;
        }

        $data = $response->json();
        $status = $data['status'] ?? null;
        if ($status === 'COMPLETED') {
            $payment->update([
                'status' => 'paid',
                'reference' => $orderId,
                'gateway_id' => $orderId,
                'gateway_response' => $data,
            ]);

            session()->forget('cart');
            return true;
        }

        $payment->update([
            'status' => 'failed',
            'gateway_response' => $data,
        ]);

        return false;
    }

    public function receipt(Payment $payment)
    {
        if ($payment->user_id !== auth()->id()) {
            abort(403);
        }

        $data = $this->receiptData($payment);
        return view('payments.receipt', array_merge(['payment' => $payment], $data));
    }

    public function receiptEscpos(ReceiptPrinter $printer, Payment $payment)
    {
        if ($payment->user_id !== auth()->id()) {
            abort(403);
        }

        try {
            $printer->printPayment($payment);
            return redirect()->route('payments.receipt', $payment)->with('status', 'Impresión enviada');
        } catch (\Throwable $e) {
            return redirect()->route('payments.receipt', $payment)->with('error', 'No se pudo imprimir: ' . $e->getMessage());
        }
    }

    public function receiptPdf(Payment $payment)
    {
        if ($payment->user_id !== auth()->id()) {
            abort(403);
        }

        $data = $this->receiptData($payment);
        $html = view('payments.receipt_pdf', array_merge(['payment' => $payment], $data))->render();

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $width = request()->integer('w', 80) === 58 ? 164 : 227;
        $dompdf->setPaper([0, 0, $width, 1200], 'portrait');
        $dompdf->render();

        $filename = 'comprobante-' . $payment->id . '.pdf';
        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    public function history()
    {
        $payments = Payment::where('user_id', auth()->id())
            ->whereIn('status', ['paid', 'awaiting_bank_transfer'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('payments.history', compact('payments'));
    }

    protected function receiptData(Payment $payment): array
    {
        $user = Auth::user();
        $customerName = $user?->name ?? ($payment->user?->name ?? 'Cliente');
        $storeName = config('app.name', 'MOVEON STORE');

        $items = $payment->cart_snapshot ?? [];
        $dt = $payment->updated_at ?? now();

        $currency = strtoupper((string) $payment->currency);
        $symbol = match ($currency) {
            'EUR' => '€',
            'GBP' => '£',
            default => '$',
        };

        return [
            'storeName' => $storeName,
            'customerName' => $customerName,
            'purchaseDate' => $dt->format('d/m/Y'),
            'purchaseTime' => $dt->format('H:i'),
            'items' => $items,
            'currencySymbol' => $symbol,
            'ticketWidth' => request()->integer('w', 80) === 58 ? 58 : 80,
        ];
    }

    protected function getPayPalAccessToken(): ?string
    {
        $clientId = (string) config('services.paypal.client_id');
        $secret = (string) config('services.paypal.secret');

        if ($clientId === '' || $secret === '') {
            return null;
        }

        $response = Http::asForm()
            ->withBasicAuth($clientId, $secret)
            ->post($this->payPalBaseUrl() . '/v1/oauth2/token', [
                'grant_type' => 'client_credentials',
            ]);

        if ($response->failed()) {
            return null;
        }

        return $response->json('access_token');
    }

    protected function payPalBaseUrl(): string
    {
        $mode = strtolower((string) config('services.paypal.mode', 'sandbox'));
        return $mode === 'live'
            ? 'https://api-m.paypal.com'
            : 'https://api-m.sandbox.paypal.com';
    }

    protected function cartTotal(array $cart): float
    {
        return (float) collect($cart)->sum(function ($item) {
            return ((float) $item['price']) * ((int) $item['quantity']);
        });
    }
}

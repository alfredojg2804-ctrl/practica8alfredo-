@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4">
    <div class="bg-white rounded-xl shadow p-6 md:p-8">
        <h1 class="text-2xl font-extrabold text-slate-800 mb-2">Checkout</h1>
        <p class="text-slate-500 mb-6">Selecciona un metodo de pago para completar tu compra.</p>

        @if(session('error'))
            <div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-700 px-4 py-3">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-700 px-4 py-3">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <h2 class="text-lg font-bold text-slate-800 mb-3">Resumen</h2>
                <div class="space-y-3">
                    @foreach($cart as $item)
                        <div class="flex items-center justify-between border border-slate-200 rounded-lg p-3">
                            <div>
                                <p class="font-semibold text-slate-700">{{ $item['name'] }}</p>
                                <p class="text-sm text-slate-500">Cantidad: {{ $item['quantity'] }}</p>
                            </div>
                            <p class="font-bold text-emerald-600">${{ number_format($item['price'] * $item['quantity'], 2) }}</p>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4 pt-4 border-t flex justify-between items-center">
                    <p class="font-bold text-slate-700">Total</p>
                    <p class="text-2xl font-extrabold text-emerald-600">${{ number_format($total, 2) }}</p>
                </div>
            </div>

            <div>
                <h2 class="text-lg font-bold text-slate-800 mb-3">Metodo de pago</h2>
                <form method="POST" action="{{ route('payments.process') }}" class="space-y-3">
                    @csrf

                    <label class="flex gap-3 border border-slate-200 rounded-lg p-4 cursor-pointer hover:border-emerald-500">
                        <input type="radio" name="payment_method" value="bank_reference" class="mt-1" checked>
                        <div>
                            <p class="font-semibold text-slate-700">Referencia bancaria</p>
                            <p class="text-sm text-slate-500">Genera referencia unica para pago por transferencia.</p>
                        </div>
                    </label>

                    <label class="flex gap-3 border border-slate-200 rounded-lg p-4 cursor-pointer hover:border-emerald-500">
                        <input type="radio" name="payment_method" value="stripe" class="mt-1">
                        <div>
                            <p class="font-semibold text-slate-700">Stripe</p>
                            <p class="text-sm text-slate-500">Pago unico con tarjeta mediante Stripe Checkout.</p>
                        </div>
                    </label>

                    <label class="flex gap-3 border border-slate-200 rounded-lg p-4 cursor-pointer hover:border-emerald-500">
                        <input type="radio" name="payment_method" value="paypal" class="mt-1">
                        <div>
                            <p class="font-semibold text-slate-700">PayPal</p>
                            <p class="text-sm text-slate-500">Pago unico redirigiendo a PayPal.</p>
                        </div>
                    </label>

                    <button type="submit" class="w-full mt-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg py-3">
                        Proceder al pago
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

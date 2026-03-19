@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4">
    <div class="bg-white rounded-xl shadow p-6 md:p-8">
        <h1 class="text-2xl font-extrabold text-slate-800 mb-2">{{ $title ?? 'Pago' }}</h1>

        @if(session('error'))
            <div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-700 px-4 py-3">
                {{ session('error') }}
            </div>
        @endif

        <div class="space-y-2 text-slate-700">
            <p><strong>Metodo:</strong> {{ strtoupper(str_replace('_', ' ', $payment->method)) }}</p>
            <p><strong>Monto:</strong> ${{ number_format($payment->amount, 2) }} {{ strtoupper($payment->currency) }}</p>
            <p><strong>Estado:</strong> {{ strtoupper($payment->status) }}</p>
            @if($payment->reference)
                <p><strong>Referencia:</strong> {{ $payment->reference }}</p>
            @endif
        </div>

        @if($payment->method === 'bank_reference')
            <div class="mt-5 rounded-lg border border-amber-200 bg-amber-50 p-4 text-amber-900">
                <p class="font-semibold">Instrucciones de pago bancario</p>
                <p class="text-sm mt-1">Banco: Banco Demo</p>
                <p class="text-sm">CLABE: 012345678901234567</p>
                <p class="text-sm">Beneficiario: Miriam Shop</p>
                <p class="text-sm">Usa la referencia exacta para identificar el pago.</p>
            </div>
        @endif

        <div class="mt-6">
            <a href="{{ route('welcome') }}" class="inline-flex bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-lg px-4 py-2">
                Volver a la tienda
            </a>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4">
    <div class="bg-white rounded-xl shadow p-6 md:p-8">
        <h1 class="text-2xl font-extrabold text-slate-800 mb-4">Comprobante de pago</h1>

        @if(session('status'))
            <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3">
                {{ session('status') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-700 px-4 py-3">
                {{ session('error') }}
            </div>
        @endif

        <div class="mb-4 flex items-center gap-3">
            <a href="{{ route('welcome') }}" class="inline-flex bg-slate-200 hover:bg-slate-300 text-slate-800 font-semibold rounded-lg px-4 py-2">
                Seguir comprando
            </a>
            <a href="{{ route('payments.receipt.pdf', $payment) }}?w={{ $ticketWidth }}" class="inline-flex bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg px-4 py-2">
                Descargar comprobante (PDF)
            </a>
            <button type="button" onclick="window.print()" class="inline-flex bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-lg px-4 py-2">
                Imprimir comprobante
            </button>
            <a href="{{ route('payments.receipt.escpos', $payment) }}" class="inline-flex bg-black hover:bg-gray-800 text-white font-semibold rounded-lg px-4 py-2">
                <i class="fas fa-print mr-2"></i> Miniprinter (80mm)
            </a>
        </div>

        <div class="ticket-preview-wrapper">
            <div class="ticket ticket-{{ $ticketWidth }}">
                <div class="ticket-header">
                    <div class="ticket-store">{{ $storeName }}</div>
                </div>
                <div class="ticket-sep">------------------------------</div>
                <div class="ticket-meta">
                    <div>Cliente: {{ $customerName }}</div>
                    <div>Pedido: #{{ $payment->id }}</div>
                    <div>Fecha: {{ $purchaseDate }}</div>
                    @if($purchaseTime ?? null)
                    <div>Hora: {{ $purchaseTime }}</div>
                    @endif
                </div>
                <div class="ticket-sep">------------------------------</div>
                <div class="ticket-table">
                    <div class="ticket-table-head">
                        <div class="col-name">Producto</div>
                        <div class="col-qty">Cant</div>
                        <div class="col-price">Precio</div>
                    </div>
                    @foreach($items as $it)
                        <div class="ticket-row">
                            <div class="col-name">{{ $it['name'] }}</div>
                            <div class="col-qty">{{ (int) $it['quantity'] }}</div>
                            <div class="col-price">{{ $currencySymbol }}{{ number_format((float)$it['price'], 2) }}</div>
                        </div>
                    @endforeach
                </div>
                <div class="ticket-sep">------------------------------</div>
                <div class="ticket-total">
                    <div class="label">TOTAL:</div>
                    <div class="value">{{ $currencySymbol }}{{ number_format((float)$payment->amount, 2) }}</div>
                </div>
                <div class="ticket-sep">------------------------------</div>
                <div class="ticket-footer">
                    <div class="ticket-meta">
                        <div>Metodo de pago: {{ strtoupper(str_replace('_', ' ', $payment->method)) }}</div>
                        @if($payment->reference)
                            <div>Referencia: {{ $payment->reference }}</div>
                        @endif
                        <div class="mt-2">Gracias por tu compra</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<style>
.ticket-preview-wrapper {
    display: flex;
    justify-content: center;
}
.ticket {
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono","Courier New", monospace;
    color: #000;
    background: #fff;
    padding: 8px 10px;
    border: 1px solid #e5e7eb;
    font-weight: 600; /* Letras más gruesas por defecto */
}
.ticket-58 { width: 58mm; }
.ticket-80 { width: 80mm; }
.ticket-header .ticket-store {
    text-align: center;
    font-weight: 800; /* Más grosor para el título */
    font-size: 1.2rem;
    letter-spacing: 1px;
}
.ticket-sep {
    text-align: center;
    margin: 6px 0;
    font-weight: 800;
}
.ticket-meta {
    font-size: 14px; /* Un poco más grande para 80mm */
    line-height: 1.4;
}
.ticket-table {
    font-size: 14px;
}
.ticket-table-head, .ticket-row {
    display: grid;
    grid-template-columns: 1fr 60px 100px; /* Ajuste para 80mm */
    column-gap: 8px;
}
.ticket-table-head {
    font-weight: 800;
}
.ticket-total {
    display: grid;
    grid-template-columns: 1fr 140px;
    font-weight: 800;
    font-size: 16px;
}
.ticket-total .label { text-align: left; }
.ticket-total .value { text-align: right; }

@media print {
    @page {
        margin: 0;
        size: 80mm auto; /* Forzar el ancho de la impresora de 80mm */
    }
    html, body {
        width: 80mm;
        margin: 0;
        padding: 0;
        background: #fff;
        -webkit-print-color-adjust: exact;
    }
    nav, footer, .mb-4, h1, .navbar, .header { display: none !important; }
    
    body * { visibility: hidden; }
    
    .ticket-preview-wrapper, .ticket-preview-wrapper * {
        visibility: visible;
    }
    
    .ticket-preview-wrapper {
        position: absolute;
        left: 0;
        top: 0;
        width: 80mm;
        display: block !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    
    .ticket {
        width: 76mm !important; /* Dejar un margen pequeño para los bordes de la impresora */
        margin: 0 !important;
        padding: 2mm 1mm !important;
        border: none !important;
        box-shadow: none !important;
        font-size: 14pt; /* Aumentar tamaño para mejor legibilidad */
    }
    
    .ticket-header .ticket-store {
        font-size: 18pt !important;
    }
    
    .ticket-table-head, .ticket-row {
        grid-template-columns: 1fr 50px 110px !important; /* Ajustar columnas para llenar el ancho */
        font-size: 14pt !important;
    }
    
    .ticket-total {
        grid-template-columns: 1fr 150px !important;
        font-size: 18pt !important;
    }
}
</style>
@endpush

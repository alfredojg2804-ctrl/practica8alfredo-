<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Comprobante #{{ $payment->id }}</title>
    <style>
        @page { margin: 0; }
        body {
            margin: 0;
            font-family: DejaVu Sans Mono, Courier New, monospace;
            color: #000;
        }
        .ticket {
            width: {{ ($ticketWidth ?? 80) }}mm;
            padding: 4mm 3mm;
            font-weight: bold; /* Todo el ticket más oscuro */
        }
        .center { text-align: center; }
        .sep { text-align: center; margin: 2mm 0; font-weight: bold; }
        .meta, .table, .total { font-size: 11pt; line-height: 1.4; }
        .table-head, .row {
            display: grid;
            grid-template-columns: 1fr 22mm 24mm; /* nombre, cant, precio */
            column-gap: 2mm;
        }
        .table-head { font-weight: bold; border-bottom: 1px dashed #000; }
        .total {
            display: grid;
            grid-template-columns: 1fr 30mm;
            font-weight: bold;
            margin-top: 2mm;
            font-size: 13pt;
        }
        .total .value { text-align: right; }
        .store { font-size: 14pt; font-weight: bold; letter-spacing: 0.4mm; }
    </style>
</head>
<body>
<div class="ticket">
    <div class="center store">{{ $storeName }}</div>
    <div class="sep">------------------------------</div>
    <div class="meta">
        <div>Cliente: {{ $customerName }}</div>
        <div>Pedido: #{{ $payment->id }}</div>
        <div>Fecha: {{ $purchaseDate }} {{ $purchaseTime }}</div>
    </div>
    <div class="sep">------------------------------</div>
    <div class="table">
        <div class="table-head">
            <div>Producto</div>
            <div>Cant</div>
            <div>Precio</div>
        </div>
        @foreach($items as $it)
            <div class="row">
                <div>{{ $it['name'] }}</div>
                <div>{{ (int) $it['quantity'] }}</div>
                <div>{{ $currencySymbol }}{{ number_format((float)$it['price'], 2) }}</div>
            </div>
        @endforeach
    </div>
    <div class="sep">------------------------------</div>
    <div class="total">
        <div>TOTAL:</div>
        <div class="value">{{ $currencySymbol }}{{ number_format((float)$payment->amount, 2) }}</div>
    </div>
    <div class="sep">------------------------------</div>
    <div class="meta">
        <div>Metodo de pago: {{ strtoupper(str_replace('_', ' ', $payment->method)) }}</div>
        @if($payment->reference)
            <div>Referencia: {{ $payment->reference }}</div>
        @endif
        <div>Gracias por tu compra</div>
    </div>
    <div class="center" style="margin-top: 2mm;">
        MOVEON STORE
    </div>
    </div>
</body>
</html>

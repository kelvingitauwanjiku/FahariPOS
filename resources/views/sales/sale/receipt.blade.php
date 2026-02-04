@php
    $setting = \App\Models\Setting::first();

    $companyName    = $setting->company_name ?? config('app.name', 'My Company');
    $companyPhone   = $setting->company_phone ?? '+254 700 000 000';
    $companyEmail   = $setting->company_email ?? 'info@company.com';
    $companyAddress = $setting->company_address ?? '123 Example St, City';

    $receiptWidth = $setting->receipt_width ?? 120;
    $currency     = $setting->currency_symbol ?? 'Ksh';
    $qrEnabled    = $setting->receipt_show_qr ?? true;
    $qrSize       = $setting->qr_code_size ?? 100;

    $prefix = $setting->sale_prefix ?? 'INV-';
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sale Receipt - {{ $prefix . $sale->invoice_no }}</title>
    <style>
        body { width: {{ $receiptWidth }}px; font-family: 'Courier New', Courier, monospace; font-size: 10px; margin: 0; padding: 0; }
        #receipt { padding: 5px 2px; }
        .center { text-align: center; }
        .right { text-align: right; }
        .bold { font-weight: bold; }
        .small { font-size: 9px; }
        .line { border-top: 1px dashed #000; margin: 2px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 1px 0; vertical-align: top; }
        .item-name { word-wrap: break-word; max-width: 70px; }
        .status { font-size: 9px; padding: 1px 2px; border: 1px solid #000; border-radius: 2px; }
        .draft { background:#f8d7da; color:#721c24; }
        .completed { background:#d4edda; color:#155724; }
        .cancelled { background:#fff3cd; color:#856404; }
        .returned { background:#cce5ff; color:#004085; }

        @media print { body { width: {{ $receiptWidth }}px; } }
    </style>
</head>
<body>

<div id="receipt">

    {{-- COMPANY INFO --}}
    <div class="center bold">{{ $companyName }}</div>
    @if($setting->receipt_show_company_details ?? true)
        <div class="center small">
            {!! nl2br(e($companyAddress)) !!}<br>
            Phone: {{ $companyPhone }}<br>
            Email: {{ $companyEmail }}
        </div>
    @endif
    <div class="line"></div>

    {{-- RECEIPT TITLE --}}
    <div class="center bold">SALES RECEIPT</div>
    <div class="center small">
        Invoice: {{ $prefix . $sale->invoice_no }}<br>
        Date: {{ $sale->sale_date?->format('d/m/Y H:i') ?? '-' }}<br>
        <span class="status {{ $sale->status }}">{{ ucfirst($sale->status) }}</span>
    </div>
    <div class="line"></div>

    {{-- CUSTOMER & WAREHOUSE --}}
    @if($setting->receipt_show_customer ?? true)
        <div class="small">
            <strong>Customer:</strong> {{ $sale->customer->name ?? 'Walk-in' }}<br>
            @if($setting->receipt_show_customer_phone ?? true && $sale->customer?->phone)
                Phone: {{ $sale->customer->phone }}<br>
            @endif
            @if($setting->receipt_show_warehouse ?? true)
                <strong>Warehouse:</strong> {{ $sale->warehouse->name ?? 'N/A' }}
            @endif
        </div>
        <div class="line"></div>
    @endif

    {{-- ITEMS --}}
    <table>
        <thead>
            <tr>
                <td class="bold">Item</td>
                <td class="right bold">Qty</td>
                <td class="right bold">Price</td>
                <td class="right bold">Total</td>
            </tr>
        </thead>
        <tbody>
            @foreach($sale->items as $item)
                <tr>
                    <td class="item-name">{{ \Illuminate\Support\Str::limit($item->product->name, 18) }}</td>
                    <td class="right">{{ number_format($item->quantity, 2) }}</td>
                    <td class="right">{{ number_format($item->charged_price, 2) }}</td>
                    <td class="right">{{ number_format(($item->charged_price * $item->quantity) - $item->discount + $item->tax_amount, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="line"></div>

    {{-- TOTALS --}}
    <table>
        <tr>
            <td class="bold">Subtotal</td>
            <td class="right bold">{{ $currency }}{{ number_format($sale->items->sum(fn($i) => $i->charged_price * $i->quantity), 2) }}</td>
        </tr>
        <tr>
            <td class="bold">Discount</td>
            <td class="right bold">{{ $currency }}{{ number_format($sale->items->sum('discount'), 2) }}</td>
        </tr>
        <tr>
            <td class="bold">Tax</td>
            <td class="right bold">{{ $currency }}{{ number_format($sale->items->sum('tax_amount'), 2) }}</td>
        </tr>
        <tr>
            <td class="bold">Total Paid</td>
            <td class="right bold">{{ $currency }}{{ number_format($sale->payments->sum('amount'), 2) }}</td>
        </tr>
        <tr>
            <td class="bold">Due</td>
            <td class="right bold">{{ $currency }}{{ number_format($sale->total_amount - $sale->payments->sum('amount'), 2) }}</td>
        </tr>
    </table>
    <div class="line"></div>

    {{-- NOTES --}}
    @if($setting->receipt_show_notes ?? true && $sale->notes)
        <div class="small"><strong>Notes:</strong><br>{{ \Illuminate\Support\Str::limit($sale->notes, 60) }}</div>
        <div class="line"></div>
    @endif

    {{-- QR CODE --}}
    @if($qrEnabled)
        <div class="center">
            @php
                $qrData = route('sales.show', $sale->id);
            @endphp
            <img src="https://api.qrserver.com/v1/create-qr-code/?size={{ $qrSize }}x{{ $qrSize }}&data={{ urlencode($qrData) }}" alt="QR Code">
        </div>
    @endif

    {{-- FOOTER --}}
    <div class="center small">
        Prepared By: {{ $sale->user->name ?? auth()->user()->name }}<br>
        Thank you for your business!
    </div>

</div>

<script>
    window.onload = () => window.print();
</script>
</body>
</html>

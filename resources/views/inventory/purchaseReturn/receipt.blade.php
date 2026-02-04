@php
    // Fetch system settings
    $setting = \App\Models\Setting::first();

    // Company Info
    $companyName   = $setting->company_name ?? config('app.name', 'My Company');
    $companyPhone  = $setting->company_phone ?? '+254 700 000 000';
    $companyEmail  = $setting->company_email ?? 'info@company.com';
    $companyAddress = $setting->company_address ?? '123 Example St, City';

    // Receipt Settings
    $receiptWidth = $setting->receipt_width ?? 120; // mm or px
    $currency     = $setting->currency_symbol ?? 'Ksh';
    $qrEnabled    = $setting->receipt_show_qr ?? true;
    $qrSize       = $setting->qr_code_size ?? 100;

    // Prefix
    $prefix = $setting->purchase_return_prefix ?? 'PRN-';
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Purchase Return Receipt - {{ $prefix . $purchaseReturn->return_no }}</title>

    <style>
        body {
            width: {{ $receiptWidth }}px;
            font-family: 'Courier New', Courier, monospace;
            font-size: 10px;
            margin: 0;
            padding: 0;
        }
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

        .refunded { background:#d4edda; color:#155724; }
        .partial { background:#fff3cd; color:#856404; }
        .draft { background:#f8d7da; color:#721c24; }
        .approved { background:#cce5ff; color:#004085; }

        @media print { body { width: {{ $receiptWidth }}px; } }
    </style>
</head>
<body>

<div id="receipt">

    {{-- ======================================
         COMPANY INFORMATION
    ======================================= --}}
    <div class="center bold">{{ $companyName }}</div>

    @if($setting->receipt_show_company_details ?? true)
        <div class="center small">
            {!! nl2br(e($companyAddress)) !!}<br>
            Phone: {{ $companyPhone }}<br>
            Email: {{ $companyEmail }}
        </div>
    @endif

    <div class="line"></div>


    {{-- ======================================
         TITLE & BASIC INFO
    ======================================= --}}
    <div class="center bold">PURCHASE RETURN</div>

    <div class="center small">
        Receipt: {{ $prefix . $purchaseReturn->return_no }}<br>
        Date: {{ $purchaseReturn->return_date->format('d/m/Y H:i') }}<br>

        <span class="status
            {{ $purchaseReturn->status == 'refunded' ? 'refunded' :
               ($purchaseReturn->status == 'partial_refund' ? 'partial' :
               ($purchaseReturn->status == 'approved' ? 'approved' : 'draft')) }}">
            {{ ucfirst(str_replace('_',' ',$purchaseReturn->status)) }}
        </span>
    </div>

    <div class="line"></div>


    {{-- ======================================
         SUPPLIER / WAREHOUSE
    ======================================= --}}
    @if($setting->receipt_show_supplier ?? true)
        <div class="small">
            <strong>Supplier: </strong>
            {{ $purchaseReturn->supplier->company_name ?? $purchaseReturn->supplier->name }}<br>

            @if($setting->receipt_show_supplier_phone ?? true)
                @if($purchaseReturn->supplier->phone)
                    Phone: {{ $purchaseReturn->supplier->phone }}<br>
                @endif
            @endif

            @if($setting->receipt_show_warehouse ?? true)
                <strong>Warehouse: </strong>{{ $purchaseReturn->warehouse->name ?? 'N/A' }}
            @endif
        </div>
        <div class="line"></div>
    @endif


    {{-- ======================================
         ITEMS LIST
    ======================================= --}}
    <table>
        <thead>
            <tr>
                <td class="bold">Item</td>
                <td class="right bold">Qty</td>
                <td class="right bold">Price</td>
            </tr>
        </thead>

        <tbody>
        @foreach($purchaseReturn->items as $item)
            <tr>
                <td class="item-name">{{ Str::limit($item->product->name, 18) }}</td>
                <td class="right">{{ number_format($item->quantity, 2) }}</td>
                <td class="right">{{ number_format($item->unit_price, 2) }}</td>
            </tr>

            @if($setting->receipt_show_item_reason ?? true)
                @if($item->reason)
                    <tr>
                        <td colspan="3" class="small">Reason: {{ Str::limit($item->reason, 30) }}</td>
                    </tr>
                @endif
            @endif

        @endforeach
        </tbody>
    </table>

    <div class="line"></div>


    {{-- ======================================
         TOTALS
    ======================================= --}}
    <table>
        <tr>
            <td class="bold">Total Return</td>
            <td class="right bold">{{ $currency }}{{ number_format($purchaseReturn->total_return_amount, 2) }}</td>
        </tr>

        @if($purchaseReturn->total_refunded > 0)
            <tr>
                <td class="bold">Refunded</td>
                <td class="right bold">{{ $currency }}{{ number_format($purchaseReturn->total_refunded, 2) }}</td>
            </tr>
        @endif
    </table>

    <div class="line"></div>


    {{-- ======================================
         NOTES
    ======================================= --}}
    @if($setting->receipt_show_notes ?? true)
        @if($purchaseReturn->notes)
            <div class="small">
                <strong>Notes:</strong><br>
                {{ Str::limit($purchaseReturn->notes, 60) }}
            </div>
            <div class="line"></div>
        @endif
    @endif


    {{-- ======================================
         QR CODE
    ======================================= --}}
    @if($qrEnabled)
        @php
            $qrData = route('purchase-returns.show', $purchaseReturn->id);
        @endphp

        <div class="center">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size={{ $qrSize }}x{{ $qrSize }}&data={{ urlencode($qrData) }}" alt="QR Code">
        </div>
    @endif


    {{-- ======================================
         FOOTER
    ======================================= --}}
    <div class="center small">
        Prepared By: {{ $purchaseReturn->createdBy->name ?? Auth::user()->name }}<br>
        Thank you for your business!
    </div>

</div>

<script>
    window.onload = () => window.print();
</script>

</body>
</html>

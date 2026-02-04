@php
    $setting = \App\Models\Setting::first();

    $companyName    = $setting->company_name ?? config('app.name', 'My Company');
    $companyPhone   = $setting->company_phone ?? '+254 700 000 000';
    $companyEmail   = $setting->company_email ?? 'info@company.com';
    $companyAddress = $setting->company_address ?? '123 Example St, City';

    // Printer width configuration
    $printerType  = $setting->printer_type ?? '80mm'; // 58mm, 80mm, 120mm
    $receiptWidth = $printerType == '58mm' ? 180 : ($printerType == '80mm' ? 240 : 360);

    // Font size scaling
    $fontSize     = $printerType == '58mm' ? 9 : ($printerType == '80mm' ? 11 : 13);
    $currency     = $setting->currency_symbol ?? 'Ksh';
    $qrEnabled    = $setting->receipt_show_qr ?? true;
    $qrSize       = $setting->qr_code_size ?? ($printerType == '58mm' ? 60 : ($printerType == '80mm' ? 80 : 100));
    $prefix       = $setting->purchase_prefix ?? 'PUR-';

    $itemColWidth = $receiptWidth - 80; // Qty + Price fixed width
    $itemsPerPage = $printerType == '58mm' ? 12 : ($printerType == '80mm' ? 18 : 25);
    $pages = ceil($purchase->items->count() / $itemsPerPage);
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Purchase Receipt - {{ $prefix . $purchase->invoice_no }}</title>
<style>
    body {
        font-family: 'Courier New', Courier, monospace;
        font-size: {{ $fontSize }}px;
        margin:0; padding:0; color:#222;
    }
    #receipt {
        width: {{ $receiptWidth }}px;
        margin: auto;
        padding: 8px;
    }
    .center { text-align: center; }
    .right { text-align: right; }
    .left { text-align: left; }
    .bold { font-weight: bold; }
    .line { border-top: 1px dashed #999; margin:4px 0; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 4px; }
    td { padding: 1px 0; vertical-align: top; }
    .item-name { max-width: {{ $itemColWidth }}px; word-wrap: break-word; }
    .status { font-size: {{ $fontSize - 1 }}px; padding: 2px 4px; border-radius: 3px; color: #fff; display:inline-block; }
    .pending { background: #f0ad4e; }
    .partial { background: #5bc0de; }
    .received { background: #5cb85c; }
    .paid { background: #0275d8; }
    .totals td { border-top: 1px solid #333; padding-top:3px; }
    .notes { font-size: {{ $fontSize - 1 }}px; margin:3px 0; }
    .qr { display:block; margin:5px auto; }
    .page-break { page-break-after: always; }

    /* ===== Desktop / PDF Styling ===== */
    @media screen {
        body { font-family: Arial, sans-serif; font-size: 14px; color:#333; }
        #receipt { width: 500px; padding: 20px; border: 1px solid #ddd; border-radius: 6px; background: #fff; margin: 20px auto; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .center { text-align: center; }
        table td { padding: 6px 0; }
        .line { border-top: 1px solid #ccc; margin:6px 0; }
        .status { color: #fff; padding: 4px 6px; border-radius: 4px; font-size: 12px; }
        .totals td { border-top: 1px solid #333; padding-top:6px; }
        .item-name { max-width: 350px; }
        .notes { font-size: 12px; margin:4px 0; }
        .qr { margin: 10px auto; }
    }

    @media print {
        body { width: {{ $receiptWidth }}px; }
    }
</style>
</head>
<body>

@for($page = 1; $page <= $pages; $page++)
    <div id="receipt">
        {{-- Header --}}
        <div class="center bold" style="font-size:{{ $fontSize + 2 }}px;">{{ $companyName }}</div>
        @if($setting->receipt_show_company_details ?? true)
            <div class="center" style="font-size:{{ $fontSize - 1 }}px; line-height:1.2;">
                {!! nl2br(e($companyAddress)) !!}<br>
                {{ $companyPhone }} | {{ $companyEmail }}
            </div>
        @endif
        <div class="line"></div>

        <div class="center bold" style="font-size:{{ $fontSize + 1 }}px;">PURCHASE RECEIPT</div>
        <div class="center" style="font-size:{{ $fontSize - 1 }}px;">
            Receipt: {{ $prefix . $purchase->invoice_no }}<br>
            Date: {{ $purchase->purchase_date->format('d/m/Y H:i') }}<br>
            <span class="status
                {{ $purchase->status == 'pending' ? 'pending' :
                   ($purchase->status == 'partial' ? 'partial' :
                   ($purchase->status == 'received' ? 'received' :
                   ($purchase->status == 'paid' ? 'paid' : 'pending'))) }}">
                {{ ucfirst($purchase->status) }}
            </span>
        </div>
        <div class="line"></div>

        {{-- Supplier / Warehouse --}}
        @if($setting->receipt_show_supplier ?? true)
            <div style="font-size:{{ $fontSize - 1 }}px;">
                <strong>Supplier: </strong>{{ $purchase->supplier->company_name ?? $purchase->supplier->name }}<br>
                @if($setting->receipt_show_supplier_phone ?? true && $purchase->supplier->phone)
                    Phone: {{ $purchase->supplier->phone }}<br>
                @endif
                @if($setting->receipt_show_warehouse ?? true)
                    <strong>Warehouse: </strong>{{ $purchase->warehouse->name ?? 'N/A' }}
                @endif
            </div>
            <div class="line"></div>
        @endif

        {{-- Items Table --}}
        <table>
            <thead>
                <tr>
                    <td class="bold left">Item</td>
                    <td class="bold right">Qty</td>
                    <td class="bold right">Price</td>
                </tr>
            </thead>
            <tbody>
            @foreach($purchase->items->slice(($page-1)*$itemsPerPage, $itemsPerPage) as $item)
                <tr>
                    <td class="item-name left">{{ Str::limit($item->product->name, 40) }}</td>
                    <td class="right">{{ number_format($item->quantity, 2) }}</td>
                    <td class="right">{{ $currency }}{{ number_format($item->unit_price, 2) }}</td>
                </tr>
                @if($setting->receipt_show_item_notes ?? true && $item->notes)
                    <tr><td colspan="3" class="notes">Note: {{ Str::limit($item->notes, 120) }}</td></tr>
                @endif
            @endforeach
            </tbody>
        </table>

        {{-- Only show totals on last page --}}
        @if($page == $pages)
            <div class="line"></div>
            <table class="totals">
                <tr>
                    <td class="bold left">Subtotal</td>
                    <td class="right">{{ $currency }}{{ number_format($purchase->items->sum(fn($i) => $i->quantity * $i->unit_price), 2) }}</td>
                </tr>
                <tr>
                    <td class="bold left">{{ $setting->tax_label ?? 'Tax' }}</td>
                    <td class="right">{{ $currency }}{{ number_format($purchase->items->sum('tax_amount'), 2) }}</td>
                </tr>
                <tr>
                    <td class="bold left">{{ $setting->discount_label ?? 'Discount' }}</td>
                    <td class="right">{{ $currency }}{{ number_format($purchase->items->sum('discount'), 2) }}</td>
                </tr>
                <tr>
                    <td class="bold left">Total</td>
                    <td class="right bold">{{ $currency }}{{ number_format($purchase->total_amount, 2) }}</td>
                </tr>
                <tr>
                    <td class="bold left">Paid</td>
                    <td class="right">{{ $currency }}{{ number_format($purchase->paid_amount, 2) }}</td>
                </tr>
                <tr>
                    <td class="bold left">Due</td>
                    <td class="right">{{ $currency }}{{ number_format($purchase->due_amount, 2) }}</td>
                </tr>
            </table>

            @if($setting->receipt_show_notes ?? true && $purchase->notes)
                <div class="notes">Notes: {{ $purchase->notes }}</div>
                <div class="line"></div>
            @endif

            @if($qrEnabled)
                @php $qrData = route('purchases.show', $purchase->id); @endphp
                <div class="center">
                    <img class="qr" src="https://api.qrserver.com/v1/create-qr-code/?size={{ $qrSize }}x{{ $qrSize }}&data={{ urlencode($qrData) }}" alt="QR Code">
                </div>
            @endif

            <div class="center" style="font-size:{{ $fontSize - 1 }}px; margin-top:3px;">
                Prepared By: {{ $purchase->createdBy->name ?? Auth::user()->name }}<br>
                Thank you for your business!
            </div>
        @endif

    </div>

    @if($page < $pages)
        <div class="page-break"></div>
    @endif
@endfor

<script>
    window.onload = () => window.print();
</script>

</body>
</html>

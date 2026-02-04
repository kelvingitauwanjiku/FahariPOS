@php
    $setting = \App\Models\Setting::first();

    $companyName    = $setting->company_name ?? config('app.name', 'Intelligence HR');
    $companyPhone   = $setting->company_phone ?? '+254 700 000 000';
    $companyEmail   = $setting->company_email ?? 'payroll@company.com';
    $companyAddress = $setting->company_address ?? 'HQ Finance Block, City';

    // Standard Thermal Width is usually ~280px-300px for 80mm
    $receiptWidth = $setting->receipt_width ?? 280;
    $currency     = $setting->currency_symbol ?? 'Ksh';
    $qrEnabled    = $setting->receipt_show_qr ?? true;
    $qrSize       = $setting->qr_code_size ?? 80;
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PayVoucher - {{ $payroll->id }}</title>
    <style>
        @page { margin: 0; }
        body {
            width: {{ $receiptWidth }}px;
            font-family: 'Courier New', Courier, monospace;
            font-size: 11px;
            margin: 0 auto;
            padding: 10px;
            color: #000;
            line-height: 1.2;
        }
        #receipt { padding: 5px; }
        .center { text-align: center; }
        .right { text-align: right; }
        .bold { font-weight: bold; }
        .border-top { border-top: 1px dashed #000; margin-top: 5px; padding-top: 5px; }
        .double-line { border-top: 3px double #000; margin: 5px 0; }
        .line { border-top: 1px dashed #000; margin: 5px 0; }

        table { width: 100%; border-collapse: collapse; }
        td { padding: 2px 0; }

        .header-title { font-size: 14px; margin-bottom: 2px; }
        .status-badge {
            border: 1px solid #000;
            padding: 2px 5px;
            display: inline-block;
            margin-top: 5px;
            text-transform: uppercase;
        }
        .total-row { font-size: 13px; }

        @media print {
            body { width: {{ $receiptWidth }}px; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>

<div id="receipt">
    {{-- COMPANY INFO --}}
    <div class="center bold header-title">{{ strtoupper($companyName) }}</div>
    <div class="center small">
        {!! nl2br(e($companyAddress)) !!}<br>
        TEL: {{ $companyPhone }}
    </div>

    <div class="double-line"></div>
    <div class="center bold">OFFICIAL PAY VOUCHER</div>
    <div class="center">#REF-{{ str_pad($payroll->id, 6, '0', STR_PAD_LEFT) }}</div>
    <div class="double-line"></div>

    {{-- EMPLOYEE INFO --}}
    <table>
        <tr>
            <td class="bold">STAFF:</td>
            <td class="right">{{ $payroll->staff->first_name }} {{ $payroll->staff->last_name }}</td>
        </tr>
        <tr>
            <td class="bold">ID:</td>
            <td class="right">{{ $payroll->staff->staff_code }}</td>
        </tr>
        <tr>
            <td class="bold">PERIOD:</td>
            <td class="right">{{ \Carbon\Carbon::parse($payroll->start_date)->format('d/m') }}-{{ \Carbon\Carbon::parse($payroll->end_date)->format('d/m/y') }}</td>
        </tr>
    </table>

    <div class="line"></div>

    {{-- EARNINGS & DEDUCTIONS --}}
    <table>
        <thead>
            <tr>
                <td class="bold">Description</td>
                <td class="right bold">Amount</td>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Basic Salary</td>
                <td class="right">{{ number_format($payroll->basic_salary, 2) }}</td>
            </tr>
            @if($payroll->allowances > 0)
            <tr>
                <td>Allowances (+)</td>
                <td class="right">{{ number_format($payroll->allowances, 2) }}</td>
            </tr>
            @endif
            @if($payroll->deductions > 0)
            <tr>
                <td>Deductions (-)</td>
                <td class="right">({{ number_format($payroll->deductions, 2) }})</td>
            </tr>
            @endif
        </tbody>
    </table>

    <div class="line"></div>

    {{-- TOTALS --}}
    <table class="total-row">
        <tr>
            <td class="bold">NET PAYABLE</td>
            <td class="right bold">{{ $currency }} {{ number_format($payroll->net_salary, 2) }}</td>
        </tr>
    </table>

    <div class="center">
        <span class="status-badge bold">{{ $payroll->status }}</span>
    </div>

    <div class="line"></div>

    {{-- METADATA --}}
    <div class="small">
        <strong>Payment Date:</strong> {{ $payroll->payment_date ? \Carbon\Carbon::parse($payroll->payment_date)->format('d/m/Y') : 'PENDING' }}<br>
        <strong>Remarks:</strong> {{ \Illuminate\Support\Str::limit($payroll->notes ?? 'N/A', 50) }}
    </div>

    @if($qrEnabled)
        <div class="center" style="margin-top: 10px;">
            @php
                // Link to digital verification
                $qrData = route('payroll.show', $payroll->id);
            @endphp
            <img src="https://api.qrserver.com/v1/create-qr-code/?size={{ $qrSize }}x{{ $qrSize }}&data={{ urlencode($qrData) }}" alt="QR Verification">
            <div style="font-size: 8px;">Scan to Verify Integrity</div>
        </div>
    @endif

    <div class="double-line"></div>
    <div class="center small">
        Issued By: {{ auth()->user()->name }}<br>
        {{ date('d/m/Y H:i:s') }}<br>
        *** End of Voucher ***
    </div>
</div>

<script>
    window.onload = () => {
        window.print();
        // Optional: Close window after printing if opened as popup
        // window.onafterprint = () => window.close();
    }
</script>
</body>
</html>

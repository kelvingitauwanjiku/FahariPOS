<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Stock Audit Report - {{ now()->format('d/m/Y') }}</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; color: #1e293b; margin: 0; padding: 0; line-height: 1.5; }
        .header { background: #4338ca; color: white; padding: 40px 30px; }
        .header table { width: 100%; }
        .header h1 { margin: 0; font-size: 24px; text-transform: uppercase; letter-spacing: 1px; }
        .header p { margin: 5px 0 0 0; opacity: 0.8; font-size: 12px; }

        .summary-boxes { margin: 30px; }
        .summary-table { width: 100%; border-collapse: collapse; }
        .summary-td {
            width: 50%;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 20px;
            text-align: center;
        }
        .summary-label { font-size: 10px; color: #64748b; text-transform: uppercase; font-weight: bold; margin-bottom: 5px; }
        .summary-value { font-size: 20px; font-weight: bold; color: #1e293b; }

        .content { padding: 0 30px; }
        .main-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .main-table th {
            background: #f1f5f9;
            color: #475569;
            text-transform: uppercase;
            font-size: 9px;
            font-weight: bold;
            padding: 12px 10px;
            text-align: left;
            border-bottom: 2px solid #cbd5e1;
        }
        .main-table td {
            padding: 12px 10px;
            font-size: 10px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: top;
        }

        .text-success { color: #059669; font-weight: bold; }
        .text-danger { color: #dc2626; font-weight: bold; }
        .sku-text { color: #64748b; font-size: 9px; }

        .footer {
            position: fixed; bottom: 30px; width: 100%;
            text-align: center; font-size: 9px; color: #94a3b8;
            border-top: 1px solid #f1f5f9; padding-top: 10px;
        }
        .pagenum:before { content: counter(page); }
    </style>
</head>
<body>

    <div class="header">
        <table>
            <tr>
                <td>
                    <h1>Stock Audit Ledger</h1>
                    <p>Internal Inventory Tracking Report</p>
                </td>
                <td style="text-align: right;">
                    <p><strong>Generated At:</strong> {{ $stats['generated_at'] }}</p>
                    <p><strong>Auditor:</strong> {{ $stats['author'] }}</p>
                </td>
            </tr>
        </table>
    </div>

    <div class="summary-boxes">
        <table class="summary-table">
            <tr>
                <td class="summary-td">
                    <div class="summary-label">Total Adjustments in Report</div>
                    <div class="summary-value">{{ $stats['total_count'] }} Entries</div>
                </td>
                <td class="summary-td">
                    <div class="summary-label">Net Inventory Fluctuation</div>
                    <div class="summary-value" style="color: {{ $stats['net_fluctuation'] >= 0 ? '#059669' : '#dc2626' }}">
                        {{ $stats['net_fluctuation'] > 0 ? '+' : '' }}{{ $stats['net_fluctuation'] }} Units
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <div class="content">
        <table class="main-table">
            <thead>
                <tr>
                    <th style="width: 15%">Timestamp</th>
                    <th style="width: 25%">Product Details</th>
                    <th style="width: 10%">Previous</th>
                    <th style="width: 10%">Change</th>
                    <th style="width: 10%">Final</th>
                    <th style="width: 20%">Reason/Authorized</th>
                </tr>
            </thead>
            <tbody>
                @foreach($adjustments as $adj)
                <tr>
                    <td>
                        {{ $adj->adjusted_at->format('d/m/Y') }}<br>
                        <span style="color: #94a3b8">{{ $adj->adjusted_at->format('H:i A') }}</span>
                    </td>
                    <td>
                        <strong>{{ $adj->product->name ?? 'Deleted Product' }}</strong><br>
                        <span class="sku-text">SKU: {{ $adj->product->sku ?? 'N/A' }}</span>
                    </td>
                    <td>{{ $adj->old_stock }}</td>
                    <td class="{{ $adj->quantity_change > 0 ? 'text-success' : 'text-danger' }}">
                        {{ $adj->quantity_change > 0 ? '+' : '' }}{{ $adj->quantity_change }}
                    </td>
                    <td><strong>{{ $adj->new_stock }}</strong></td>
                    <td>
                        <span style="display: block">{{ $adj->reason ?? 'No reason provided' }}</span>
                        <span class="sku-text">Auth by: {{ $adj->user->name ?? 'System' }}</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="footer">
        Confidential Document - For Internal Use Only - Page <span class="pagenum"></span>
    </div>

</body>
</html>

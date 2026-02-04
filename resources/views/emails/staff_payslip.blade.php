<div style="font-family: sans-serif; padding: 20px; color: #333;">
    <h2>Salary Remittance Advice</h2>
    <p>Hello {{ $payroll->staff->full_name }},</p>
    <p>Your payslip for the period <strong>{{ $payroll->start_date->format('d M Y') }}</strong> to <strong>{{ $payroll->end_date->format('d M Y') }}</strong> has been processed.</p>

    <div style="background: #f8fafc; padding: 15px; border-radius: 10px; border: 1px solid #e2e8f0;">
        <h3 style="margin-top: 0;">Summary</h3>
        <table width="100%">
            <tr><td>Basic Salary:</td><td align="right">${{ number_format($payroll->basic_salary, 2) }}</td></tr>
            <tr><td>Allowances:</td><td align="right">+${{ number_format($payroll->allowances, 2) }}</td></tr>
            <tr><td>Deductions:</td><td align="right">-${{ number_format($payroll->deductions, 2) }}</td></tr>
            <tr style="font-weight: bold; font-size: 1.2em;">
                <td>Net Take Home:</td>
                <td align="right">${{ number_format($payroll->net_salary, 2) }}</td>
            </tr>
        </table>
    </div>

    <p>Please login to the portal to view the full fiscal breakdown and QR verification.</p>
    <p>Regards,<br>{{ $setting->company_name ?? 'Finance Department' }}</p>
</div>

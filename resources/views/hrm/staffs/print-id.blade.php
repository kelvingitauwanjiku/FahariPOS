@php
    // Fetch global settings
    $setting = \App\Models\Setting::first();

    $companyName    = $setting->company_name ?? config('app.name', 'My Company');
    $companyPhone   = $setting->company_phone ?? '+254 700 000 000';
    $companyEmail   = $setting->company_email ?? 'info@company.com';
    $companyAddress = $setting->company_address ?? '123 Example St, City';

    // Dynamic styling from DB
    $primaryColor   = $setting->primary_color ?? '#4f46e5';
    $secondaryColor = $setting->secondary_color ?? '#06b6d4';
    $qrSize         = $setting->qr_code_size ?? 100;
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ID Card – {{ $staff->first_name }}</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: {{ $primaryColor }};
            --secondary: {{ $secondaryColor }};
            --dark: #0f172a;
            --muted: #64748b;
            --success: #10b981;
            --gold: linear-gradient(135deg, #facc15, #eab308);
        }

        * { box-sizing: border-box; -webkit-print-color-adjust: exact; }

        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: #f1f5f9;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 40px 20px;
            gap: 40px;
        }

        .id-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 50px;
        }

        .id-card {
            width: 340px;
            height: 530px;
            border-radius: 24px;
            background: white;
            box-shadow: 0 30px 60px rgba(0,0,0,0.12);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(0,0,0,0.08);
        }

        .side-label {
            position: absolute;
            top: 20px;
            right: -30px;
            background: var(--dark);
            color: white;
            padding: 5px 40px;
            transform: rotate(45deg);
            font-size: 10px;
            font-weight: 800;
            z-index: 100;
        }

        /* FRONT SIDE */
        .header-accent {
            height: 140px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            clip-path: polygon(0 0, 100% 0, 100% 70%, 0% 100%);
            padding: 25px;
            color: white;
        }

        .photo-box {
            width: 140px;
            height: 140px;
            border-radius: 20px;
            background: white;
            padding: 6px;
            position: absolute;
            top: 70px;
            left: 50%;
            transform: translateX(-50%);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
            z-index: 10;
        }

        .photo-box img {
            width: 100%; height: 100%;
            border-radius: 14px;
            object-fit: cover;
        }

        .smart-chip {
            width: 42px; height: 32px;
            background: var(--gold);
            border-radius: 6px;
            position: absolute;
            top: 160px; left: 25px;
            box-shadow: inset 0 0 5px rgba(0,0,0,0.2);
        }

        /* BACK SIDE */
        .back-top {
            height: 50px;
            background: var(--dark);
            display: flex;
            align-items: center;
            padding: 0 20px;
            color: #475569;
            font-size: 9px;
            letter-spacing: 1px;
        }

        .qr-outer {
            margin: 40px auto 20px;
            padding: 15px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            width: fit-content;
        }

        .content {
            margin-top: 85px;
            padding: 0 25px;
            text-align: center;
        }

        .name { font-size: 24px; font-weight: 800; color: var(--dark); margin-bottom: 2px; }
        .designation {
            font-size: 12px; font-weight: 700; color: var(--primary);
            text-transform: uppercase; letter-spacing: 2px;
            margin-bottom: 25px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            text-align: left;
            padding: 15px;
            background: #f8fafc;
            border-radius: 18px;
        }

        .label { font-size: 9px; font-weight: 800; color: var(--muted); text-transform: uppercase; display: block; }
        .value { font-size: 11px; font-weight: 700; color: var(--dark); }

        .footer-brand {
            position: absolute;
            bottom: 0;
            width: 100%;
            padding: 18px;
            text-align: center;
            border-top: 1px solid #f1f5f9;
            font-weight: 900;
            letter-spacing: 2px;
            font-size: 12px;
            color: var(--primary);
            background: white;
        }

        @media print {
            .no-print { display: none; }
            body { background: white; padding: 0; }
            .id-card { box-shadow: none; border: 1px solid #ddd; break-inside: avoid; margin-bottom: 20px; }
        }
    </style>
</head>
<body>

<div class="no-print">
    <button onclick="window.print()" style="padding: 12px 30px; background: var(--primary); color: white; border: none; border-radius: 12px; font-weight: 700; cursor: pointer;">
        <i class='bx bx-printer'></i> Confirm & Print Official ID
    </button>
</div>

<div class="id-container">

    <div class="id-card">
        <div class="side-label">FRONT</div>
        <div class="header-accent">
            <div style="font-weight: 900; letter-spacing: 1px; font-size: 16px;">{{ strtoupper($companyName) }}</div>
            <div style="font-size: 10px; opacity: 0.8; letter-spacing: 2px;">SECURE ACCESS SYSTEM</div>
        </div>

        <div class="smart-chip"></div>

        <div class="photo-box">
            @if($staff->profile_picture)
                <img src="{{ asset('storage/' . $staff->profile_picture) }}">
            @else
                <img src="https://ui-avatars.com/api/?name={{ urlencode($staff->first_name) }}&background={{ str_replace('#', '', $primaryColor) }}&color=fff&size=256">
            @endif
        </div>

        <div class="content">
            <div class="name">{{ $staff->first_name }} {{ $staff->last_name }}</div>
            <div class="designation">{{ $staff->designation ?? 'Technical Staff' }}</div>

            <div class="info-grid">
                <div class="item">
                    <span class="label">ID Number</span>
                    <span class="value">{{ $staff->staff_code }}</span>
                </div>
                <div class="item">
                    <span class="label">Department</span>
                    <span class="value">{{ $staff->department->name ?? 'General' }}</span>
                </div>
                <div class="item">
                    <span class="label">Blood Group</span>
                    <span class="value" style="color: #ef4444;">{{ $staff->blood_group ?? 'O+' }}</span>
                </div>
                <div class="item">
                    <span class="label">Issued</span>
                    <span class="value">{{ date('M Y') }}</span>
                </div>
            </div>
        </div>

        <div class="footer-brand">
            <i class='bx bxs-badge-check'></i> VERIFIED OFFICIAL
        </div>
    </div>

    <div class="id-card">
        <div class="side-label">BACK</div>
        <div class="back-top">
            AUTH // {{ $setting->sale_prefix ?? 'SEC' }}-{{ str_pad($staff->id, 5, '0', STR_PAD_LEFT) }}
        </div>

        <div class="content" style="margin-top: 20px; text-align: left;">
            <h4 style="font-size: 13px; color: var(--dark); margin-bottom: 8px;">Security Protocols</h4>
            <p style="font-size: 9px; color: var(--muted); line-height: 1.5;">
                This identification card is the property of <strong>{{ $companyName }}</strong>.
                Found cards should be returned to: <br>
                {{ $companyAddress }}<br>
                Contact: {{ $companyPhone }}
            </p>

            <div class="qr-outer">
                @php
                    $qrData = route('staffs.show', $staff->id);
                @endphp
                <img src="https://api.qrserver.com/v1/create-qr-code/?size={{ $qrSize }}x{{ $qrSize }}&data={{ urlencode($qrData) }}" width="{{ $qrSize }}">
                <div style="font-size: 8px; text-align: center; margin-top: 8px; color: var(--muted); font-weight: 800;">SCAN TO VERIFY</div>
            </div>

            <div style="background: rgba(16, 185, 129, 0.1); padding: 12px; border-radius: 12px; border: 1px solid rgba(16, 185, 129, 0.2);">
                <span class="label" style="color: var(--success);">Authorization Level</span>
                <span class="value" style="font-size: 13px;">LEVEL 0{{ $staff->role_id ?? '1' }} SECURED ACCESS</span>
            </div>
        </div>

        <div class="footer-brand" style="color: var(--muted); font-size: 9px; letter-spacing: 1px;">
            &copy; {{ date('Y') }} {{ $companyName }}
        </div>
    </div>

</div>

</body>
</html>

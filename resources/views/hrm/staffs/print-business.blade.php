@php
    $setting = \App\Models\Setting::first();

    $companyName    = $setting->company_name ?? config('app.name', 'My Company');
    $companyPhone   = $setting->company_phone ?? '+254 700 000 000';
    $companyEmail   = $setting->company_email ?? 'info@company.com';
    $companyAddress = $setting->company_address ?? '123 Example St, City';
    $companyWebsite = $setting->company_website ?? 'www.company.com';

    // Fetch dynamic colors and QR size from DB
    $primaryColor   = $setting->primary_color ?? '#6366f1';
    $accentColor    = $setting->secondary_color ?? '#22d3ee';
    $qrSize         = $setting->qr_code_size ?? 85;
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Business Card – {{ $staff->first_name }}</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #0f172a;
            --primary: {{ $primaryColor }};
            --accent: {{ $accentColor }};
            --text-light: #f8fafc;
            --text-dim: #94a3b8;
            --card-width: 500px;
            --card-height: 280px;
        }

        * { box-sizing: border-box; -webkit-print-color-adjust: exact; }

        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background: #f1f5f9;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 60px 20px;
            gap: 40px;
        }

        .card-container {
            display: flex;
            flex-direction: column;
            gap: 50px;
        }

        /* Card Base */
        .biz-card {
            width: var(--card-width);
            height: var(--card-height);
            border-radius: 16px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
        }

        /* FRONT SIDE: Dark Executive */
        .card-front {
            background: var(--bg-dark);
            color: var(--text-light);
            display: flex;
            align-items: center;
            padding: 40px;
        }

        .front-design-element {
            position: absolute;
            top: -50px;
            right: -50px;
            width: 200px;
            height: 200px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 50%;
            opacity: 0.15;
            filter: blur(40px);
        }

        .logo-section {
            flex: 1;
            border-left: 3px solid var(--primary);
            padding-left: 25px;
            z-index: 5;
        }

        .logo-section h2 {
            margin: 0;
            font-size: 24px;
            letter-spacing: 4px;
            font-weight: 900;
            text-transform: uppercase;
        }

        .logo-section p {
            margin: 5px 0 0;
            font-size: 10px;
            color: var(--accent);
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        /* BACK SIDE: Minimal Info */
        .card-back {
            background: white;
            color: var(--bg-dark);
            display: flex;
            padding: 0;
            border: 1px solid #e2e8f0;
        }

        .back-sidebar {
            width: 12px;
            background: linear-gradient(to bottom, var(--primary), var(--accent));
        }

        .back-content {
            flex: 1;
            padding: 35px;
            display: flex;
            justify-content: space-between;
        }

        .staff-info h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 800;
            color: var(--bg-dark);
        }

        .staff-info h3 {
            margin: 5px 0 25px;
            font-size: 11px;
            font-weight: 600;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .contact-details {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 11px;
            color: #475569;
            text-decoration: none;
        }

        .contact-item i {
            color: var(--primary);
            font-size: 14px;
        }

        .qr-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .qr-code {
            padding: 8px;
            background: #f8fafc;
            border-radius: 12px;
            border: 1px solid #f1f5f9;
        }

        .vcard-text {
            font-size: 8px;
            font-weight: 800;
            color: var(--text-dim);
            text-align: center;
        }

        @media print {
            .no-print { display: none; }
            body { background: white; padding: 0; }
            .biz-card { box-shadow: none; break-inside: avoid; margin-bottom: 30px; }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <button onclick="window.print()" style="padding: 12px 25px; background: var(--bg-dark); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: bold;">
            <i class='bx bx-printer'></i> PRINT BUSINESS CARD
        </button>
    </div>

    <div class="card-container">

        <div class="biz-card card-front">
            <div class="front-design-element"></div>
            <div class="logo-section">
                <h2>{{ $companyName }}</h2>
                <p>{{ $setting->company_tagline ?? 'Official Representative' }}</p>
            </div>
            <div style="position: absolute; bottom: 35px; right: 40px; font-size: 9px; opacity: 0.6; letter-spacing: 2px; color: var(--accent);">
                {{ strtoupper($setting->sale_prefix ?? 'CORP') }}-ID: {{ $staff->staff_code }}
            </div>
        </div>

        <div class="biz-card card-back">
            <div class="back-sidebar"></div>
            <div class="back-content">
                <div class="staff-info">
                    <h1>{{ $staff->first_name }} {{ $staff->last_name }}</h1>
                    <h3>{{ $staff->designation ?? 'Team Member' }}</h3>

                    <div class="contact-details">
                        <div class="contact-item">
                            <i class='bx bxs-envelope'></i>
                            {{ $staff->email }}
                        </div>
                        <div class="contact-item">
                            <i class='bx bxs-phone-call'></i>
                            {{ $staff->phone ?? $companyPhone }}
                        </div>
                        <div class="contact-item">
                            <i class='bx bxs-globe'></i>
                            {{ $companyWebsite }}
                        </div>
                        <div class="contact-item">
                            <i class='bx bxs-map-pin'></i>
                            {{ $staff->city ?? 'Main Office' }}, {{ $staff->country ?? 'HQ' }}
                        </div>
                    </div>
                </div>

                <div class="qr-wrapper">
                    <div class="qr-code">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size={{ $qrSize }}x{{ $qrSize }}&data={{ urlencode(route('staffs.show', $staff->id)) }}" alt="vCard QR">
                    </div>
                    <span class="vcard-text">SCAN TO<br>SAVE CONTACT</span>
                </div>
            </div>

            <div style="position: absolute; bottom: 10px; width: 100%; text-align: center; font-size: 7px; color: var(--text-dim); text-transform: uppercase; letter-spacing: 1px;">
                &copy; {{ date('Y') }} {{ $companyName }} | {{ $companyAddress }}
            </div>
        </div>

    </div>

</body>
</html>

<footer class="page-footer d-flex justify-content-between align-items-center px-4 py-2 mt-auto"
        style="
            background: rgba(255,255,255,0.25);
            backdrop-filter: blur(6px);
            border-top: 1px solid rgba(0,0,0,0.08);
            font-size: 13px;
        ">

    <div class="text-muted">
        © {{ date('Y') }}
        <span class="fw-semibold">{{ $setting->company_name ?? 'Transacta Inventory' }}</span>.
        All rights reserved.
    </div>

    <div class="text-muted d-none d-md-block" style="font-size: 12px;">
        Powered by <strong>Probusiness & Office Solutions.</strong>
    </div>

</footer>


@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-lg" style="border-radius: 20px;">
                <div class="card-body p-5 text-center">
                    <h2 class="fw-bold text-primary mb-3">Live Attendance Scanner</h2>
                    <p class="text-muted">Align the Staff QR code within the highlighted box</p>

                    <div id="reader" style="width: 100%; border-radius: 15px; overflow: hidden; border: none;"></div>

                    <div id="result-log" class="mt-4">
                        <span class="badge bg-light text-dark p-2 px-3 shadow-sm">Status: Waiting for scan...</span>
                    </div>

                    <div class="mt-4 d-flex justify-content-center gap-2">
                        <a href="{{ route('attendance.index') }}" class="btn btn-outline-secondary rounded-pill">
                            <i class="bx bx-list-ul"></i> View Logs
                        </a>
                        <button onclick="location.reload()" class="btn btn-primary rounded-pill">
                            <i class="bx bx-refresh"></i> Reset Camera
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<audio id="successSound" src="https://assets.mixkit.co/active_storage/sfx/2185/2185-preview.mp3"></audio>
<audio id="errorSound" src="https://assets.mixkit.co/active_storage/sfx/2188/2188-preview.mp3"></audio>

<script src="https://unpkg.com/html5-qrcode"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    const successSound = document.getElementById('successSound');
    const errorSound = document.getElementById('errorSound');
    let isProcessing = false;

    function onScanSuccess(decodedText, decodedResult) {
        if (isProcessing) return; // Prevent multiple scans at once
        isProcessing = true;

        // Visual feedback
        document.getElementById('result-log').innerHTML = '<div class="spinner-border text-primary" role="status"></div>';

        fetch("{{ route('attendance.verify-scan') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ qr_code: decodedText })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                successSound.play();
                Swal.fire({
                    icon: 'success',
                    title: data.type === 'in' ? 'Clock In Success' : 'Clock Out Success',
                    text: data.message,
                    timer: 2500,
                    showConfirmButton: false
                });
            } else {
                errorSound.play();
                Swal.fire({
                    icon: 'error',
                    title: 'Scan Failed',
                    text: data.message
                });
            }
        })
        .catch(err => {
            console.error(err);
            Swal.fire('Error', 'Server connection failed', 'error');
        })
        .finally(() => {
            // Wait 3 seconds before allowing next scan
            setTimeout(() => {
                isProcessing = false;
                document.getElementById('result-log').innerHTML = '<span class="badge bg-light text-dark p-2 px-3 shadow-sm">Ready for next scan</span>';
            }, 3000);
        });
    }

    function startScanner() {
        const config = {
            fps: 10,
            qrbox: { width: 250, height: 250 },
            aspectRatio: 1.0
        };

        const html5QrcodeScanner = new Html5QrcodeScanner("reader", config, false);
        html5QrcodeScanner.render(onScanSuccess);
    }

    document.addEventListener('DOMContentLoaded', startScanner);
</script>

<style>
    #reader__dashboard_section_csr button {
        background-color: #0d6efd !important;
        color: white !important;
        border: none !important;
        padding: 8px 20px !important;
        border-radius: 5px !important;
        margin-bottom: 10px;
    }
    #reader { border: none !important; }
    #reader__scan_region img { display: none; } /* Hide the placeholder image */
</style>
@endsection

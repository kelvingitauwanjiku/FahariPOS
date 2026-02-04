@extends('layouts.app')

@section('title', 'Modify Leave Authorization')

@section('content')

<style>
    :root {
        --primary-accent: #6366f1;
        --glass-bg: rgba(255, 255, 255, 0.9);
    }

    .page-content { background: #f4f7fa; min-height: 100vh; padding-bottom: 50px; }

    .edit-card {
        border: none;
        border-radius: 24px;
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.03);
    }

    .form-label {
        font-weight: 700;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        margin-bottom: 8px;
    }

    .form-control, .form-select {
        border-radius: 12px;
        padding: 12px 15px;
        border: 1px solid #e2e8f0;
        font-weight: 500;
        transition: all 0.2s;
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--primary-accent);
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
    }

    /* Review Sidebar */
    .review-sidebar {
        background: #1e293b;
        border-radius: 20px;
        color: white;
        padding: 30px;
        position: sticky;
        top: 20px;
    }

    .days-display {
        font-size: 2.5rem;
        font-weight: 800;
        color: #38bdf8;
        line-height: 1;
    }

    .status-indicator {
        padding: 10px;
        border-radius: 12px;
        background: rgba(255,255,255,0.05);
        margin-top: 20px;
        border-left: 4px solid #6366f1;
    }
</style>

<div class="page-content">
    <div class="row align-items-center mb-4">
        <div class="col">
            <h2 class="fw-bold text-dark mb-1">Adjust Leave Record</h2>
            <p class="text-muted mb-0 small">Updating absence ledger for <strong>{{ $leave->staff->first_name }} {{ $leave->staff->last_name }}</strong></p>
        </div>
        <div class="col-auto">
            <a href="{{ route('leave.index') }}" class="btn btn-light rounded-pill px-4 border shadow-sm">
                <i class='bx bx-arrow-back me-1'></i> Back to Ledger
            </a>
        </div>
    </div>

    <form action="{{ route('leave.update', $leave->id) }}" method="POST" id="leaveForm">
        @csrf
        @method('PUT')

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card edit-card">
                    <div class="card-body p-4 p-md-5">
                        <div class="row g-4">
                            <h5 class="fw-bold text-dark mb-2"><i class='bx bx-edit-alt me-2 text-primary'></i>Modify Timeframe</h5>

                            {{-- Staff (Readonly) --}}
                            <div class="col-md-6">
                                <label class="form-label">Employee</label>
                                <input type="text" class="form-control bg-light" value="{{ $leave->staff->first_name }} {{ $leave->staff->last_name }}" readonly>
                                <input type="hidden" name="staff_id" value="{{ $leave->staff_id }}">
                            </div>

                            {{-- Leave Type --}}
                            <div class="col-md-6">
                                <label class="form-label">Category</label>
                                <select name="type" class="form-select @error('type') is-invalid @enderror">
                                    @foreach(['annual','sick','casual','unpaid'] as $type)
                                        <option value="{{ $type }}" {{ (old('type') ?? $leave->type) == $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Dates --}}
                            <div class="col-md-6">
                                <label class="form-label">Start Date</label>
                                <input type="date" name="start_date" id="start_date" value="{{ old('start_date') ?? $leave->start_date }}" class="form-control date-trigger @error('start_date') is-invalid @enderror">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">End Date</label>
                                <input type="date" name="end_date" id="end_date" value="{{ old('end_date') ?? $leave->end_date }}" class="form-control date-trigger @error('end_date') is-invalid @enderror">
                            </div>

                            <div class="col-12">
                                <label class="form-label">Reason / Notes</label>
                                <textarea name="reason" rows="3" class="form-control">{{ old('reason') ?? $leave->reason }}</textarea>
                            </div>

                            <h5 class="fw-bold text-dark mt-5 mb-2"><i class='bx bx-check-shield me-2 text-primary'></i>Management Review</h5>

                            {{-- Status --}}
                            <div class="col-md-6">
                                <label class="form-label">Approval Status</label>
                                <select name="status" class="form-select @error('status') is-invalid @enderror">
                                    @foreach(['pending','approved','rejected'] as $status)
                                        <option value="{{ $status }}" {{ (old('status') ?? $leave->status) == $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Approved By --}}
                            <div class="col-md-6">
                                <label class="form-label">Authorized By</label>
                                <select name="approved_by" class="form-select">
                                    <option value="">-- Select Approver --</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ (old('approved_by') ?? $leave->approved_by) == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Comments --}}
                            <div class="col-12">
                                <label class="form-label">Managerial Comments</label>
                                <textarea name="comments" rows="3" class="form-control" placeholder="Explain approval/rejection decision...">{{ old('comments') ?? $leave->comments }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="review-sidebar shadow-lg">
                    <div class="mb-4">
                        <div class="small text-white-50 text-uppercase fw-bold mb-1">Updated Duration</div>
                        <div class="days-display"><span id="live_days">{{ $leave->total_days }}</span> <small style="font-size: 1rem;">Days</small></div>
                        <input type="hidden" name="total_days" id="total_days_hidden" value="{{ $leave->total_days }}">
                    </div>

                    <div class="status-indicator">
                        <div class="small text-white-50 text-uppercase fw-bold mb-1">Current Ledger Status</div>
                        <div class="fw-bold text-uppercase" id="current_status_text">{{ $leave->status }}</div>
                    </div>

                    <p class="extra-small text-white-50 mt-4">
                        <i class='bx bx-history me-1'></i>
                        Last modified: {{ $leave->updated_at->format('d M Y, H:i') }}
                    </p>

                    <div class="d-grid mt-5">
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-bold">
                            Update Record
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const startInput = document.getElementById('start_date');
        const endInput = document.getElementById('end_date');
        const daysDisplay = document.getElementById('live_days');
        const hiddenTotal = document.getElementById('total_days_hidden');

        function updateCalculation() {
            if (startInput.value && endInput.value) {
                const start = new Date(startInput.value);
                const end = new Date(endInput.value);

                if (end >= start) {
                    const diffTime = Math.abs(end - start);
                    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
                    daysDisplay.innerText = diffDays;
                    hiddenTotal.value = diffDays;
                } else {
                    daysDisplay.innerText = "0";
                    hiddenTotal.value = 0;
                }
            }
        }

        document.querySelectorAll('.date-trigger').forEach(input => {
            input.addEventListener('change', updateCalculation);
        });
    });
</script>
@endsection

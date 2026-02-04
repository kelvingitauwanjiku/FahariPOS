@extends('layouts.app')

@section('title', 'Manual Attendance Entry')

@section('content')

<style>
    /* Premium Root Variables - Synced with Index UI */
    :root {
        --glass-bg: rgba(255, 255, 255, 0.9);
        --primary-gradient: linear-gradient(135deg, #6366f1 0%, #4338ca 100%);
    }

    .page-content { background: #f8fafc; min-height: 100vh; }

    /* Form Card Glassmorphism */
    .main-card {
        border: none;
        border-radius: 24px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
    }

    .form-label {
        font-weight: 700;
        font-size: 0.85rem;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-control, .form-select {
        border-radius: 12px;
        padding: 12px 16px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        transition: all 0.3s;
    }

    .form-control:focus, .form-select:focus {
        background: #fff;
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
    }

    .btn-action-primary {
        background: var(--primary-gradient);
        border: none;
        border-radius: 14px;
        padding: 14px 30px;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
        transition: 0.3s;
        color: white;
    }

    .btn-action-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(99, 102, 241, 0.4);
        color: white;
    }

    .info-box {
        background: #eff6ff;
        border-radius: 16px;
        padding: 20px;
        border-left: 5px solid #3b82f6;
    }
</style>

<div class="page-content">

    <div class="row align-items-center mb-5">
        <div class="col">
            <h2 class="fw-bold text-dark mb-1">Manual Log Entry</h2>
            <p class="text-muted mb-0">Override or manually record workforce presence</p>
        </div>
        <div class="col-auto">
            <a href="{{ route('attendance.index') }}" class="btn btn-light rounded-pill px-4 shadow-sm border">
                <i class="bx bx-arrow-back me-1"></i> Return to Intelligence
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card main-card">
                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('attendance.store') }}" method="POST">
                        @csrf

                        <div class="row g-4">
                            <div class="col-md-12">
                                <label class="form-label">Employee Selection <span class="text-danger">*</span></label>
                                <select name="staff_id" class="form-select @error('staff_id') is-invalid @enderror">
                                    <option value="">Search by Name or Staff Code...</option>
                                    @foreach($staffs as $staff)
                                        <option value="{{ $staff->id }}" {{ old('staff_id') == $staff->id ? 'selected' : '' }}>
                                            {{ $staff->first_name }} {{ $staff->last_name }} — ({{ $staff->staff_code }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('staff_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Log Date <span class="text-danger">*</span></label>
                                <input type="date" name="date" value="{{ old('date', date('Y-m-d')) }}" class="form-control @error('date') is-invalid @enderror">
                                @error('date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Presence Status <span class="text-danger">*</span></label>
                                <select name="status" class="form-select @error('status') is-invalid @enderror">
                                    <option value="present" {{ old('status') == 'present' ? 'selected' : '' }}>On-Time (Present)</option>
                                    <option value="late" {{ old('status') == 'late' ? 'selected' : '' }}>Late Arrival</option>
                                    <option value="absent" {{ old('status') == 'absent' ? 'selected' : '' }}>Absent</option>
                                    <option value="leave" {{ old('status') == 'leave' ? 'selected' : '' }}>Approved Leave</option>
                                </select>
                                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Clock In Time</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 rounded-start-3"><i class='bx bx-log-in-circle text-success'></i></span>
                                    <input type="time" name="clock_in_time" value="{{ old('clock_in_time') }}" class="form-control border-start-0">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Clock Out Time</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 rounded-start-3"><i class='bx bx-log-out-circle text-danger'></i></span>
                                    <input type="time" name="clock_out_time" value="{{ old('clock_out_time') }}" class="form-control border-start-0">
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Internal Remarks</label>
                                <textarea name="notes" rows="3" class="form-control" placeholder="Add any specific context for this manual entry...">{{ old('notes') }}</textarea>
                            </div>

                            <div class="col-12 pt-3">
                                <button type="submit" class="btn btn-primary btn-action-primary">
                                    <i class="bx bx-check-double me-1"></i> Finalize Log Entry
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="info-box mb-4">
                <h5 class="fw-bold text-primary mb-3"><i class='bx bx-info-circle me-2'></i>Security Protocol</h5>
                <p class="small text-muted mb-0">
                    Manual logs are tracked and audited. Your user ID ({{ auth()->user()->name }}) will be recorded as the creator of this entry to maintain organizational integrity.
                </p>
            </div>

            <div class="card main-card bg-white border">
                <div class="card-body p-4 text-center">
                    <div class="mb-3">
                        <i class='bx bx-qr-scan text-muted' style="font-size: 50px; opacity: 0.3;"></i>
                    </div>
                    <h6 class="fw-bold">Using Automated Scanning?</h6>
                    <p class="text-muted small">For faster processing, we recommend using the live QR hardware interface.</p>
                    <a href="{{ route('attendance.scan') }}" class="btn btn-dark btn-sm rounded-pill px-4">Open Scanner</a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

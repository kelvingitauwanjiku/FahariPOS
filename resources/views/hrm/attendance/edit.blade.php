@extends('layouts.app')

@section('title', 'Modify Attendance Record')

@section('content')

<style>
    :root {
        --glass-bg: rgba(255, 255, 255, 0.9);
        --primary-gradient: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); /* Warning Amber for Edit */
        --save-gradient: linear-gradient(135deg, #6366f1 0%, #4338ca 100%);
    }

    .page-content { background: #f8fafc; min-height: 100vh; }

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
    }

    .btn-save {
        background: var(--save-gradient);
        border: none;
        border-radius: 14px;
        padding: 14px 30px;
        font-weight: 600;
        color: white;
        transition: 0.3s;
    }

    .edit-badge {
        background: #fef3c7;
        color: #92400e;
        padding: 8px 16px;
        border-radius: 10px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
    }
</style>

<div class="page-content">

    <div class="row align-items-center mb-5">
        <div class="col">
            <div class="edit-badge mb-2">
                <i class='bx bx-edit-alt me-2'></i> RECORD MODIFICATION MODE
            </div>
            <h2 class="fw-bold text-dark mb-1">Adjust Log: {{ $attendance->staff->first_name }}</h2>
            <p class="text-muted mb-0">Original Entry Date: {{ \Carbon\Carbon::parse($attendance->date)->format('F d, Y') }}</p>
        </div>
        <div class="col-auto">
            <a href="{{ route('attendance.index') }}" class="btn btn-light rounded-pill px-4 border shadow-sm">
                Cancel Changes
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card main-card">
                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('attendance.update', $attendance->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-4">
                            <div class="col-md-12">
                                <label class="form-label">Employee</label>
                                <input type="text" class="form-control bg-light" value="{{ $attendance->staff->first_name }} {{ $attendance->staff->last_name }} ({{ $attendance->staff->staff_code }})" disabled>
                                <input type="hidden" name="staff_id" value="{{ $attendance->staff_id }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Presence Status</label>
                                <select name="status" class="form-select @error('status') is-invalid @enderror">
                                    @foreach(['present' => 'On-Time', 'late' => 'Late Arrival', 'absent' => 'Absent', 'leave' => 'Leave'] as $key => $label)
                                        <option value="{{ $key }}" {{ $attendance->status == $key ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Log Date</label>
                                <input type="date" name="date" value="{{ $attendance->date }}" class="form-control">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Corrected Clock In</label>
                                <input type="time" name="clock_in_time" value="{{ $attendance->clock_in_time }}" class="form-control">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Corrected Clock Out</label>
                                <input type="time" name="clock_out_time" value="{{ $attendance->clock_out_time }}" class="form-control">
                            </div>

                            <div class="col-12">
                                <label class="form-label">Reason for Modification</label>
                                <textarea name="notes" rows="3" class="form-control" placeholder="Explain why this record is being edited...">{{ $attendance->notes }}</textarea>
                            </div>

                            <div class="col-12 pt-3 text-end">
                                <button type="submit" class="btn btn-save shadow">
                                    <i class="bx bx-save me-1"></i> Update Intelligence Record
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card main-card border mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class='bx bx-history me-2 text-primary'></i>Log Metadata</h6>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Created By:</span>
                        <span class="small fw-bold">{{ $attendance->creator->name ?? 'System' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Original IP:</span>
                        <span class="small fw-bold">{{ $attendance->clock_in_ip ?? 'N/A' }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted small">Last Updated:</span>
                        <span class="small fw-bold">{{ $attendance->updated_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

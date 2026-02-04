@extends('layouts.app')

@section('title', 'Authorize Leave')

@section('content')

<style>
    :root {
        --primary-accent: #6366f1;
        --glass-bg: rgba(255, 255, 255, 0.9);
    }

    .page-content { background: #f4f7fa; min-height: 100vh; padding-bottom: 50px; }

    .form-card {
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

    /* Intelligence Sidebar */
    .summary-box {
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

    .policy-item {
        background: rgba(255,255,255,0.05);
        border-radius: 12px;
        padding: 12px;
        margin-bottom: 10px;
        font-size: 0.85rem;
    }
</style>

<div class="page-content">
    <div class="row align-items-center mb-4">
        <div class="col">
            <h2 class="fw-bold text-dark mb-1">New Leave Authorization</h2>
            <p class="text-muted mb-0 small">Enter absence details into the digital ledger.</p>
        </div>
        <div class="col-auto">
            <a href="{{ route('leave.index') }}" class="btn btn-light rounded-pill px-4 border shadow-sm">
                <i class='bx bx-arrow-back me-1'></i> Back to Ledger
            </a>
        </div>
    </div>

    <form action="{{ route('leave.store') }}" method="POST" id="leaveForm">
        @csrf

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card form-card">
                    <div class="card-body p-4 p-md-5">
                        <div class="row g-4">
                            <h5 class="fw-bold text-dark mb-2"><i class='bx bx-user-pin me-2 text-primary'></i>Employee Context</h5>

                            {{-- Staff Selection --}}
                            <div class="col-md-6">
                                <label class="form-label">Target Staff <span class="text-danger">*</span></label>
                                <select name="staff_id" class="form-select @error('staff_id') is-invalid @enderror" required>
                                    <option value="">-- Choose Staff Member --</option>
                                    @foreach($staffs as $staff)
                                        <option value="{{ $staff->id }}" {{ old('staff_id') == $staff->id ? 'selected' : '' }}>
                                            {{ $staff->first_name }} {{ $staff->last_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('staff_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- Leave Type --}}
                            <div class="col-md-6">
                                <label class="form-label">Absence Category <span class="text-danger">*</span></label>
                                <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                                    <option value="">-- Select Category --</option>
                                    @foreach(['annual','sick','casual','unpaid'] as $type)
                                        <option value="{{ $type }}" {{ old('type') == $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                                    @endforeach
                                </select>
                                @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <h5 class="fw-bold text-dark mt-5 mb-2"><i class='bx bx-calendar me-2 text-primary'></i>Timeframe & Calculation</h5>

                            {{-- Start Date --}}
                            <div class="col-md-6">
                                <label class="form-label">Start Date <span class="text-danger">*</span></label>
                                <input type="date" name="start_date" id="start_date" value="{{ old('start_date') }}" class="form-control date-trigger @error('start_date') is-invalid @enderror" required>
                                @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- End Date --}}
                            <div class="col-md-6">
                                <label class="form-label">End Date <span class="text-danger">*</span></label>
                                <input type="date" name="end_date" id="end_date" value="{{ old('end_date') }}" class="form-control date-trigger @error('end_date') is-invalid @enderror" required>
                                @error('end_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- Reason --}}
                            <div class="col-12">
                                <label class="form-label">Primary Reason / Notes</label>
                                <textarea name="reason" rows="3" class="form-control" placeholder="Detail the necessity for this leave...">{{ old('reason') }}</textarea>
                            </div>

                            <h5 class="fw-bold text-dark mt-5 mb-2"><i class='bx bx-shield-quarter me-2 text-primary'></i>Approval & Status</h5>

                            {{-- Status --}}
                            <div class="col-md-6">
                                <label class="form-label">Initial Status <span class="text-danger">*</span></label>
                                <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                    @foreach(['pending','approved','rejected'] as $status)
                                        <option value="{{ $status }}" {{ old('status', 'pending') == $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                                    @endforeach
                                </select>
                                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- Approved By --}}
                            <div class="col-md-6">
                                <label class="form-label">Authorizing Manager</label>
                                <select name="approved_by" class="form-select">
                                    <option value="">-- Select Approver --</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ old('approved_by') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Comments --}}
                            <div class="col-12">
                                <label class="form-label">Internal Management Comments</label>
                                <textarea name="comments" rows="3" class="form-control" placeholder="Add any management remarks here...">{{ old('comments') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="summary-box shadow-lg">
                    <div class="mb-4">
                        <div class="small text-white-50 text-uppercase fw-bold mb-1">Total Leave Days</div>
                        <div class="days-display"><span id="live_days">0</span> <small style="font-size: 1rem;">Days</small></div>
                        <input type="hidden" name="total_days" id="total_days_hidden" value="{{ old('total_days', 0) }}">
                    </div>

                    <div class="policy-item">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-white-50">Work Days</span>
                            <span class="fw-bold text-info" id="work_days">0</span>
                        </div>
                        <div class="progress" style="height: 4px; background: rgba(255,255,255,0.1);">
                            <div class="progress-bar bg-info" style="width: 100%"></div>
                        </div>
                    </div>

                    <p class="extra-small text-white-50 mt-4">
                        <i class='bx bx-info-circle me-1'></i>
                        The duration is calculated by inclusive calendar days. Ensure dates align with company holiday policies.
                    </p>

                    <div class="d-grid mt-5">
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-bold">
                            Commit to Ledger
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
        const workDaysText = document.getElementById('work_days');

        function updateCalculation() {
            if (startInput.value && endInput.value) {
                const start = new Date(startInput.value);
                const end = new Date(endInput.value);

                if (end >= start) {
                    const diffTime = Math.abs(end - start);
                    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;

                    daysDisplay.innerText = diffDays;
                    hiddenTotal.value = diffDays;
                    workDaysText.innerText = diffDays;
                } else {
                    daysDisplay.innerText = "0";
                    hiddenTotal.value = 0;
                    workDaysText.innerText = "0";
                }
            }
        }

        document.querySelectorAll('.date-trigger').forEach(input => {
            input.addEventListener('change', updateCalculation);
        });

        // Run once on load for old() data
        updateCalculation();
    });
</script>
@endsection

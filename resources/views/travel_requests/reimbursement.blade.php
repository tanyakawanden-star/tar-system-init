@extends('layouts.app')

@section('title', 'Reimbursement - ' . ($travelRequest->ta_number ?? ''))

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-0">Reimbursement</h4>
            <small class="text-muted">
                Travel Authorization: {{ $travelRequest->ta_number }} &mdash;
                {{ $travelRequest->destination }}
            </small>
        </div>
        <a href="{{ route('travel-requests.index') }}" class="btn btn-outline-secondary btn-sm">
            &laquo; Back to List
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>There were some problems with your input:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success py-2">
            {{ session('success') }}
        </div>
    @endif

    <div class="row g-4">
        {{-- Summary --}}
        <div class="col-lg-6">
            <div class="card mb-3">
                <div class="card-header bg-light">
                    <strong>Travel Summary</strong>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">TA No.</dt>
                        <dd class="col-sm-8">{{ $travelRequest->ta_number }}</dd>

                        <dt class="col-sm-4">Employee</dt>
                        <dd class="col-sm-8">
                            {{ $travelRequest->user->name ?? '-' }}<br>
                            <span class="text-muted small">{{ $travelRequest->department }}</span>
                        </dd>

                        <dt class="col-sm-4">Destination</dt>
                        <dd class="col-sm-8">{{ $travelRequest->destination }}</dd>

                        <dt class="col-sm-4">Period</dt>
                        <dd class="col-sm-8">
                            @if($travelRequest->departure_date && $travelRequest->return_date)
                                {{ $travelRequest->departure_date->format('d M Y') }}
                                &ndash;
                                {{ $travelRequest->return_date->format('d M Y') }}
                            @else
                                -
                            @endif
                        </dd>

                        <dt class="col-sm-4">Est. Cost</dt>
                        <dd class="col-sm-8">
                            {{ $travelRequest->currency }} {{ number_format($travelRequest->estimated_cost, 2) }}
                        </dd>

                        <dt class="col-sm-4">Cash Advance</dt>
                        <dd class="col-sm-8">
                            {{ $travelRequest->currency }} {{ number_format($travelRequest->advance_amount, 2) }}
                        </dd>

                        <dt class="col-sm-4">Purpose</dt>
                        <dd class="col-sm-8">{{ $travelRequest->purpose }}</dd>
                    </dl>
                </div>
            </div>

            @if($travelRequest->reimbursement_status !== 'none')
                <div class="card">
                    <div class="card-header bg-light">
                        <strong>Current Reimbursement Status</strong>
                    </div>
                    <div class="card-body">
                        <p class="mb-1">
                            Status:
                            <strong>{{ ucfirst($travelRequest->reimbursement_status) }}</strong>
                        </p>
                        <p class="mb-0">
                            Settlement:
                            @if($travelRequest->settlement_type === 'pay_to_employee')
                                Company pays employee
                                {{ $travelRequest->currency }} {{ number_format($travelRequest->settlement_amount, 2) }}
                            @elseif($travelRequest->settlement_type === 'refund_to_company')
                                Employee refunds company
                                {{ $travelRequest->currency }} {{ number_format($travelRequest->settlement_amount, 2) }}
                            @else
                                No difference
                            @endif
                        </p>
                    </div>
                </div>
            @endif
        </div>

        {{-- Actual expense form --}}
        <div class="col-lg-6">
            <form method="POST" action="{{ route('travel-requests.reimbursement.store', $travelRequest) }}">
                @csrf

                <div class="card mb-3">
                    <div class="card-header bg-light">
                        <strong>Actual Expenses</strong>
                    </div>
                    <div class="card-body">
                        <div class="mb-2">
                            <label class="form-label">Air Ticket</label>
                            <input type="number" step="0.01" min="0" name="actual_ticket"
                                   id="actual_ticket"
                                   class="form-control form-control-sm actual-input @error('actual_ticket') is-invalid @enderror"
                                   value="{{ old('actual_ticket', $travelRequest->actual_ticket) }}">
                            @error('actual_ticket')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-2">
                            <label class="form-label">Hotel / Accommodation</label>
                            <input type="number" step="0.01" min="0" name="actual_hotel"
                                   id="actual_hotel"
                                   class="form-control form-control-sm actual-input @error('actual_hotel') is-invalid @enderror"
                                   value="{{ old('actual_hotel', $travelRequest->actual_hotel) }}">
                            @error('actual_hotel')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-2">
                            <label class="form-label">Daily Allowance</label>
                            <input type="number" step="0.01" min="0" name="actual_daily"
                                   id="actual_daily"
                                   class="form-control form-control-sm actual-input @error('actual_daily') is-invalid @enderror"
                                   value="{{ old('actual_daily', $travelRequest->actual_daily) }}">
                            @error('actual_daily')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Local Transportation / Others</label>
                            <input type="number" step="0.01" min="0" name="actual_other"
                                   id="actual_other"
                                   class="form-control form-control-sm actual-input @error('actual_other') is-invalid @enderror"
                                   value="{{ old('actual_other', $travelRequest->actual_other) }}">
                            @error('actual_other')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="border-top pt-2 mt-2">
                            <label class="form-label fw-semibold">Total Actual Expense</label>
                            <div class="input-group input-group-sm mb-1">
                                <span class="input-group-text">{{ $travelRequest->currency }}</span>
                                <input type="number" step="0.01" min="0"
                                       id="actual_total_display"
                                       class="form-control"
                                       value="{{ $travelRequest->actual_total }}"
                                       readonly>
                            </div>
                            <small class="text-muted">
                                Otomatis menjumlahkan semua komponen actual.
                            </small>
                        </div>

                        <div class="border-top pt-2 mt-3">
                            <label class="form-label fw-semibold">Settlement (System Calculation)</label>
                            <div class="mb-1">
                                <span class="small text-muted">
                                    Positive = company pays employee, Negative = employee refunds company
                                </span>
                            </div>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text">{{ $travelRequest->currency }}</span>
                                <input type="text"
                                       id="settlement_preview"
                                       class="form-control"
                                       readonly>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-success">
                        Save Reimbursement
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const inputs = document.querySelectorAll('.actual-input');
    const totalField = document.getElementById('actual_total_display');
    const settlementPreview = document.getElementById('settlement_preview');
    const advance = {{ (float) $travelRequest->advance_amount }};

    function updateTotals() {
        let total = 0;
        inputs.forEach(i => {
            const val = parseFloat(i.value);
            if (!isNaN(val)) total += val;
        });
        totalField.value = total.toFixed(2);

        const diff = total - advance;
        let desc = diff.toFixed(2) + ' (';

        if (diff > 0) {
            desc += 'Company pays employee)';
        } else if (diff < 0) {
            desc += 'Employee refunds company)';
        } else {
            desc += 'No settlement)';
        }

        settlementPreview.value = desc;
    }

    inputs.forEach(i => i.addEventListener('input', updateTotals));
    updateTotals();
});
</script>
@endpush

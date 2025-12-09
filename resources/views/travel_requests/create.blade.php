{{-- resources/views/travel_requests/create.blade.php --}}
@extends('layouts.app')

@section('title', 'New Travel Request')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-0">New Travel Request</h4>
            <small class="text-muted">Travel Authorization &amp; Reimbursement Form</small>
        </div>
        <a href="{{ route('travel-requests.index') }}" class="btn btn-outline-secondary btn-sm">
            &laquo; Back to List
        </a>
    </div>

    {{-- Error messages --}}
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

    <form method="POST" action="{{ route('travel-requests.store') }}">
        @csrf

        <div class="row g-4">
            {{-- LEFT COLUMN --}}
            <div class="col-lg-8">

                {{-- SECTION: EMPLOYEE INFORMATION --}}
                <div class="card mb-3">
                    <div class="card-header bg-light">
                        <strong>Section A – Employee Information</strong>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            {{-- Travel Authorization No (display only, follow PDF header) --}}
                            <div class="col-md-6">
                                <label class="form-label">Travel Authorization No.</label>
                                <input type="text" class="form-control form-control-sm" 
                                       value="Will be generated automatically" readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Date of Request</label>
                                <input type="text" class="form-control form-control-sm" 
                                       value="{{ now()->format('d M Y') }}" readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control form-control-sm"
                                       value="{{ auth()->user()->name }}" readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="text" class="form-control form-control-sm"
                                       value="{{ auth()->user()->email }}" readonly>
                            </div>

                            {{-- Opsional: disesuaikan manual dengan PDF, tidak tersimpan di DB --}}
                            <div class="col-md-6">
                                <label class="form-label">Employee No. / NIK</label>
                                <input type="text" class="form-control form-control-sm" placeholder="(NIK)">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Department</label>
                                <input type="text" class="form-control form-control-sm" placeholder="(Department)">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Position / Title</label>
                                <input type="text" class="form-control form-control-sm" placeholder="(Position)">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SECTION: TRAVEL DETAILS (core fields ke DB) --}}
                <div class="card mb-3">
                    <div class="card-header bg-light">
                        <strong>Section B – Travel Details</strong>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label for="destination" class="form-label">Destination (City / Country)</label>
                                <input type="text" name="destination" id="destination"
                                       class="form-control form-control-sm @error('destination') is-invalid @enderror"
                                       value="{{ old('destination') }}" required>
                                @error('destination')
                                <div class="invalid-feedback">{{ $error }}</div>
                                @enderror
                            </div>

                            <div class="col-md-12">
                                <label for="purpose" class="form-label">Purpose of Travel</label>
                                <textarea name="purpose" id="purpose" rows="3"
                                          class="form-control form-control-sm @error('purpose') is-invalid @enderror"
                                          placeholder="e.g. Customer meeting, training, project support, etc."
                                          required>{{ old('purpose') }}</textarea>
                                @error('purpose')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="departure_date" class="form-label">Departure Date</label>
                                <input type="date" name="departure_date" id="departure_date"
                                       class="form-control form-control-sm @error('departure_date') is-invalid @enderror"
                                       value="{{ old('departure_date') }}" required>
                                @error('departure_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="return_date" class="form-label">Return Date</label>
                                <input type="date" name="return_date" id="return_date"
                                       class="form-control form-control-sm @error('return_date') is-invalid @enderror"
                                       value="{{ old('return_date') }}" required>
                                @error('return_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Number of Days</label>
                                <input type="text" class="form-control form-control-sm" id="days_display" readonly>
                            </div>

                            <div class="col-md-6">
                                <label for="transport_mode" class="form-label">Transportation</label>
                                <select name="transport_mode" id="transport_mode"
                                        class="form-select form-select-sm @error('transport_mode') is-invalid @enderror"
                                        required>
                                    <option value="">-- Select --</option>
                                    <option value="air" {{ old('transport_mode') == 'air' ? 'selected' : '' }}>Airplane</option>
                                    <option value="train" {{ old('transport_mode') == 'train' ? 'selected' : '' }}>Train</option>
                                    <option value="car" {{ old('transport_mode') == 'car' ? 'selected' : '' }}>Car</option>
                                    <option value="other" {{ old('transport_mode') == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('transport_mode')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Travel Type</label>
                                <div class="d-flex gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="travel_type_display"
                                               id="domestic" checked>
                                        <label class="form-check-label" for="domestic">
                                            Domestic
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="travel_type_display"
                                               id="overseas">
                                        <label class="form-check-label" for="overseas">
                                            Overseas
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SECTION: REMARKS --}}
                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <strong>Section C – Remarks</strong>
                    </div>
                    <div class="card-body">
                        <textarea class="form-control form-control-sm" rows="3"
                                  name="remarks_display"
                                  placeholder="Additional information (if any), e.g. customer name, project code, special instruction, etc."></textarea>
                    </div>
                </div>

            </div>

            {{-- RIGHT COLUMN --}}
            <div class="col-lg-4">

                {{-- SECTION: COST ESTIMATION (breakdown seperti di PDF; total -> estimated_cost) --}}
                <div class="card mb-3">
                    <div class="card-header bg-light">
                        <strong>Section D – Cost Estimation</strong>
                    </div>
                    <div class="card-body">
                        <div class="mb-2">
                            <label class="form-label">Currency</label>
                            <select class="form-select form-select-sm" id="currency_display">
                                <option value="IDR">IDR</option>
                                <option value="USD">USD</option>
                                <option value="EUR">EUR</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <div class="mb-2">
                            <label class="form-label">Air Ticket</label>
                            <input type="number" step="0.01" min="0" id="cost_ticket"
                                   class="form-control form-control-sm cost-input" placeholder="0">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Hotel / Accommodation</label>
                            <input type="number" step="0.01" min="0" id="cost_hotel"
                                   class="form-control form-control-sm cost-input" placeholder="0">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Daily Allowance</label>
                            <input type="number" step="0.01" min="0" id="cost_daily"
                                   class="form-control form-control-sm cost-input" placeholder="0">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Local Transportation / Others</label>
                            <input type="number" step="0.01" min="0" id="cost_other"
                                   class="form-control form-control-sm cost-input" placeholder="0">
                        </div>

                        <div class="border-top pt-2 mt-2">
                            <label class="form-label fw-semibold">Total Estimated Cost</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text" id="currency_prefix">IDR</span>
                                <input type="number" step="0.01" min="0"
                                       name="estimated_cost" id="estimated_cost"
                                       class="form-control @error('estimated_cost') is-invalid @enderror"
                                       value="{{ old('estimated_cost') }}" readonly>
                            </div>
                            <small class="text-muted">
                                Total ini akan otomatis menjumlahkan seluruh komponen biaya dan disimpan ke database.
                            </small>
                            @error('estimated_cost')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- SECTION: CASH ADVANCE DISPLAY (opsional, belum ke DB) --}}
                <div class="card mb-3">
                    <div class="card-header bg-light">
                        <strong>Section E – Cash Advance (Optional)</strong>
                    </div>
                    <div class="card-body">
                        <div class="form-check form-check-sm mb-2">
                            <input class="form-check-input" type="checkbox" id="need_advance_display">
                            <label class="form-check-label" for="need_advance_display">
                                Request cash advance
                            </label>
                        </div>
                        <input type="number" step="0.01" min="0"
                               id="advance_amount_display"
                               class="form-control form-control-sm"
                               placeholder="Amount (not stored yet – for reference only)">
                    </div>
                </div>

                {{-- SUBMIT --}}
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">
                        Submit Travel Request
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // === Hitung jumlah hari kerja (Mon–Fri) ===
    const dep = document.getElementById('departure_date');
    const ret = document.getElementById('return_date');
    const daysDisplay = document.getElementById('days_display');

    function workingDaysBetween(d1, d2) {
        if (d2 < d1) return 0;

        let count = 0;
        const cur = new Date(d1.getTime());

        while (cur <= d2) {
            const day = cur.getDay(); // 0=Sun, 6=Sat
            if (day !== 0 && day !== 6) {
                count++;
            }
            cur.setDate(cur.getDate() + 1);
        }

        return count;
    }

    function updateDays() {
        if (!dep.value || !ret.value) {
            daysDisplay.value = '';
            return;
        }
        const d1 = new Date(dep.value);
        const d2 = new Date(ret.value);
        if (isNaN(d1.getTime()) || isNaN(d2.getTime()) || d2 < d1) {
            daysDisplay.value = '';
            return;
        }
        const wd = workingDaysBetween(d1, d2);
        daysDisplay.value = wd;
    }

    dep.addEventListener('change', updateDays);
    ret.addEventListener('change', updateDays);
    updateDays();

    // === Travel type -> hidden field ===
    const radios = document.querySelectorAll('input[name="travel_type_display"]');
    const travelTypeHidden = document.getElementById('travel_type');

    radios.forEach(r => {
        r.addEventListener('change', function () {
            travelTypeHidden.value = this.value;
        });
    });

    // === Hitung total estimated cost dari breakdown ===
    const inputs = document.querySelectorAll('.cost-input');
    const totalField = document.getElementById('estimated_cost');
    const currencySelect = document.getElementById('currency');
    const prefix = document.getElementById('currency_prefix');

    function updateTotal() {
        let total = 0;
        inputs.forEach(i => {
            const val = parseFloat(i.value);
            if (!isNaN(val)) total += val;
        });
        totalField.value = total > 0 ? total.toFixed(2) : '';
    }

    inputs.forEach(i => i.addEventListener('input', updateTotal));
    updateTotal();

    currencySelect.addEventListener('change', function () {
        prefix.textContent = this.value;
    });
});
</script>
@endpush


@extends('layouts.app')

@section('title', 'Travel Requests')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Travel Requests</h4>
        <a href="{{ route('travel-requests.create') }}" class="btn btn-primary btn-sm">
            New Travel Request
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success py-2">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>TA No.</th>
                            <th>Employee</th>
                            <th>Destination</th>
                            <th>Period</th>
                            <th>Est. Cost</th>
                            <th>Advance</th>
                            <th>Approval</th>
                            <th>Reimbursement</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($requests as $req)
                        <tr>
                            <td>{{ $req->ta_number }}</td>
                            <td>
                                <div class="fw-semibold">{{ $req->user->name ?? '-' }}</div>
                                <div class="small text-muted">{{ $req->department }}</div>
                            </td>
                            <td>{{ $req->destination }}</td>
                            <td>
                                @if($req->departure_date && $req->return_date)
                                    {{ $req->departure_date->format('d M Y') }}
                                    &ndash;
                                    {{ $req->return_date->format('d M Y') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $req->currency }} {{ number_format($req->estimated_cost, 2) }}</td>
                            <td>{{ $req->currency }} {{ number_format($req->advance_amount, 2) }}</td>
                            <td>
                                {{-- Simple overall approval status (ambil yang "terendah") --}}
                                @php
                                    $statuses = [
                                        $req->manager_approval_status,
                                        $req->finance_approval_status,
                                        $req->director_approval_status,
                                    ];
                                    $overall = 'approved';
                                    if (in_array('rejected', $statuses)) {
                                        $overall = 'rejected';
                                    } elseif (in_array('pending', $statuses)) {
                                        $overall = 'pending';
                                    }
                                @endphp

                                @if($overall === 'approved')
                                    <span class="badge bg-success">Approved</span>
                                @elseif($overall === 'rejected')
                                    <span class="badge bg-danger">Rejected</span>
                                @else
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @endif
                            </td>
                            <td>
                                @if($req->reimbursement_status === 'submitted')
                                    <span class="badge bg-info text-dark">Submitted</span>
                                @elseif($req->reimbursement_status === 'closed')
                                    <span class="badge bg-success">Closed</span>
                                @else
                                    <span class="badge bg-secondary">Not yet</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('travel-requests.reimbursement', $req) }}"
                                   class="btn btn-outline-success btn-sm">
                                    Reimbursement
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-3">
                                No travel requests found.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($requests->hasPages())
            <div class="card-footer">
                {{ $requests->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

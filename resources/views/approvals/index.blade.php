@extends('layouts.app')
@section('title','Approvals')
@section('content')
<h3>Pending approvals</h3>

@if(session('status'))
  <div class="alert alert-success">{{ session('status') }}</div>
@endif

@if($approvals->isEmpty())
  <div class="alert alert-info">No approvals.</div>
@else
  <div class="list-group">
    @foreach($approvals as $a)
      <div class="list-group-item">
        <div class="d-flex justify-content-between">
          <div>
            <a href="{{ route('travel-requests.show', $a->travelRequest) }}">{{ $a->travelRequest->title }}</a>
            <div class="small text-muted">Requested by: {{ $a->travelRequest->user->name ?? '—' }}</div>
          </div>

          <div class="text-end">
            <form action="{{ route('approvals.approve', $a) }}" method="POST" class="d-inline">
              @csrf
              <button class="btn btn-sm btn-success">Approve</button>
            </form>
            <form action="{{ route('approvals.reject', $a) }}" method="POST" class="d-inline">
              @csrf
              <button class="btn btn-sm btn-danger">Reject</button>
            </form>
          </div>
        </div>
      </div>
    @endforeach
  </div>
  <div class="mt-3">{{ $approvals->links() }}</div>
@endif
@endsection

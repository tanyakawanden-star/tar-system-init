@extends('layouts.app')
@section('title',$item->title)
@section('content')
<div class="row">
  <div class="col-lg-9">
    <div class="card mb-3">
      <div class="card-body">
        <h4>{{ $item->title }} <small class="text-muted">({{ ucfirst($item->status) }})</small></h4>
        <p><strong>Destination:</strong> {{ $item->destination }}</p>
        <p><strong>Dates:</strong> {{ $item->start_date }} — {{ $item->end_date ?? '—' }}</p>
        <p>{{ $item->purpose }}</p>

        <div class="mt-3">
          <a href="{{ route('travel-requests.edit', $item) }}" class="btn btn-outline-primary">Edit</a>
          <a href="{{ route('travel-requests.pdf', $item) }}" class="btn btn-outline-secondary">Export PDF</a>
        </div>
      </div>
    </div>

    @include('travel-requests._expenses', ['travel_request' => $item])
  </div>

  <div class="col-lg-3">
    <div class="card">
      <div class="card-body">
        <h6>Meta</h6>
        <p class="small">Requested by: {{ $item->user->name ?? '—' }}</p>
        <p class="small">Created: {{ $item->created_at->format('Y-m-d') }}</p>
      </div>
    </div>
  </div>
</div>
@endsection

@extends('layouts.app')
@section('title','Edit: '.$item->title)
@section('content')
<div class="card">
  <div class="card-body">
    <h4>Edit travel request</h4>

    <form action="{{ route('travel-requests.update', $item) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label class="form-label">Title</label>
        <input name="title" value="{{ old('title', $item->title) }}" class="form-control" required>
      </div>

      <div class="mb-3 row">
        <div class="col-md-6">
          <label class="form-label">Start date</label>
          <input type="date" name="start_date" value="{{ old('start_date', $item->start_date) }}" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">End date</label>
          <input type="date" name="end_date" value="{{ old('end_date', $item->end_date) }}" class="form-control">
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">Destination</label>
        <input name="destination" value="{{ old('destination', $item->destination) }}" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Purpose</label>
        <textarea name="purpose" class="form-control">{{ old('purpose', $item->purpose) }}</textarea>
      </div>

      <div class="d-grid">
        <button class="btn btn-primary">Save</button>
      </div>
    </form>
  </div>
</div>
@endsection

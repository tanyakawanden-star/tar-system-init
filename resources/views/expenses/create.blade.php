@extends('layouts.app')
@section('title','Add Expense')
@section('content')
<div class="card">
  <div class="card-body">
    <h4>Add expense for "{{ $travel_request->title }}"</h4>

    <form action="{{ route('travel-requests.expenses.store', $travel_request) }}" method="POST">
      @csrf

      <div class="row">
        <div class="col-md-4 mb-3">
          <label class="form-label">Date</label>
          <input type="date" name="date" class="form-control" required>
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label">Amount</label>
          <input type="number" step="0.01" name="amount" class="form-control" required>
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label">Category</label>
          <input type="text" name="category" class="form-control" required>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">Note</label>
        <textarea name="note" class="form-control"></textarea>
      </div>

      <div class="d-grid">
        <button class="btn btn-primary">Save expense</button>
      </div>
    </form>
  </div>
</div>
@endsection

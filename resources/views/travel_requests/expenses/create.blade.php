@extends('layouts.app')
@section('header','Upload Expenses')

@section('content')
<div class="max-w-3xl mx-auto">
  <h2 class="text-xl font-semibold mb-4">Add Expenses for {{ $travelRequest->tar_id }}</h2>
  <form method="POST" action="{{ route('travel-requests.expenses.store', $travelRequest) }}" enctype="multipart/form-data" id="expense-form">
    @csrf
    <div class="bg-white p-4 shadow rounded grid grid-cols-1 gap-4">
      <div>
        <label class="block text-sm font-medium">Type</label>
        <select name="type" class="mt-1 block w-full" required>
          <option>Airfare</option>
          <option>Accommodation</option>
          <option>Meals</option>
          <option>Transport</option>
          <option>Other</option>
        </select>
      </div>
      <div>
        <label class="block text-sm font-medium">Amount</label>
        <input type="number" step="0.01" name="amount" class="mt-1 block w-full" required />
      </div>
      <div>
        <label class="block text-sm font-medium">Currency</label>
        <input name="currency" value="IDR" class="mt-1 block w-full" />
      </div>

      <div>
        <label class="block text-sm font-medium">Receipts (multiple allowed, max 5 files, max 10MB total)</label>
        <div id="receipt-dropzone-multi" class="mt-1 p-6 border-2 border-dashed rounded cursor-pointer text-center">
          Drag & drop receipts here, or click to select
        </div>
        <input id="receipt-input-multi" type="file" name="receipts[]" multiple class="hidden" />
        <div id="receipt-preview-multi" class="mt-2"></div>
      </div>

      <div>
        <label class="block text-sm font-medium">Notes</label>
        <textarea name="notes" class="mt-1 block w-full"></textarea>
      </div>

      <div class="flex justify-end">
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Upload</button>
      </div>
    </div>
  </form>
</div>

@push('scripts')
  <script src="{{ asset('build/resources/js/receipts-multi.js') }}"></script>
@endpush
@endsection

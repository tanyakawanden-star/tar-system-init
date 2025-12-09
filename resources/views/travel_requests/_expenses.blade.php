<div class="card">
  <div class="card-body">
    <h5>Expenses
      <a href="{{ route('travel-requests.expenses.create', $travel_request) }}" class="btn btn-sm btn-outline-primary float-end">Add expense</a>
    </h5>

    @php $expenses = $travel_request->expenses ?? collect(); @endphp

    @if($expenses->isEmpty())
      <p class="text-muted">No expenses recorded.</p>
    @else
      <ul class="list-group">
        @foreach($expenses as $ex)
          <li class="list-group-item d-flex justify-content-between">
            <div>
              <strong>{{ $ex->category }}</strong> <div class="small text-muted">{{ $ex->note }}</div>
            </div>
            <div class="text-end">
              <div>{{ number_format($ex->amount,2) }}</div>
              <div class="small text-muted">{{ $ex->date }}</div>
            </div>
          </li>
        @endforeach
      </ul>
    @endif
  </div>
</div>

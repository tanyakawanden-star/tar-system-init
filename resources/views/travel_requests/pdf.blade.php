{{-- PDF template mapping to uploaded file: /mnt/data/Template TAR 2024.pdf --}}
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
    .h1 { font-size: 18px; font-weight: bold; }
    .muted { color: #666; font-size: 11px; }
    table { width:100%; border-collapse: collapse; }
    td, th { padding:6px; border: 1px solid #ddd; }
  </style>
</head>
<body>
  <h1 class="h1">Travel Authorization Request — {{ $travelRequest->tar_id }}</h1>
  <p class="muted">Applicant: {{ $travelRequest->user->name }} — Project: {{ $travelRequest->project }}</p>

  <h3>Travel Details</h3>
  <table>
    <tr><th>Destination</th><td>{{ $travelRequest->country }} / {{ $travelRequest->location }}</td></tr>
    <tr><th>Dates</th><td>{{ optional($travelRequest->departure_date)->format('Y-m-d') }} — {{ optional($travelRequest->return_date)->format('Y-m-d') }}</td></tr>
    <tr><th>Days</th><td>{{ $travelRequest->days }}</td></tr>
    <tr><th>Hotel</th><td>{{ $travelRequest->hotel_name }}</td></tr>
  </table>

  <h3>Estimated Costs</h3>
  <table>
    <thead><tr><th>Item</th><th>Amount</th></tr></thead>
    <tbody>
      @if(is_array($travelRequest->estimated_costs))
        @foreach($travelRequest->estimated_costs as $label => $amount)
          <tr><td>{{ $label }}</td><td>{{ number_format($amount,2) }}</td></tr>
        @endforeach
      @endif
      <tr><th>Total</th><th>{{ number_format($travelRequest->estimated_total,2) }}</th></tr>
    </tbody>
  </table>

  <h3>Approval Timeline</h3>
  <table>
    <thead><tr><th>Level</th><th>Approver</th><th>Status</th><th>Remarks</th></tr></thead>
    <tbody>
      @foreach($travelRequest->approvals as $a)
        <tr>
          <td>{{ ucfirst($a->level) }}</td>
          <td>{{ optional($a->approver)->name }}</td>
          <td>{{ $a->decision }}</td>
          <td>{{ $a->remarks }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>

  <p class="muted">Template source: /mnt/data/Template TAR 2024.pdf — map the form fields here when you refine layout.</p>
</body>
</html>

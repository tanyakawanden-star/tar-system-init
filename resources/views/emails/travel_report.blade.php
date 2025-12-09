<!doctype html>
<html>
<body>
  <p>Dear {{ $tar->user->name }},</p>
  <p>Please find attached the Travel Report for <strong>{{ $tar->tar_id }}</strong>.</p>
  <p>Summary:</p>
  <ul>
    <li>Project: {{ $tar->project ?? '-' }}</li>
    <li>Travel dates: {{ $tar->departure_date }} → {{ $tar->return_date }}</li>
    <li>Estimated total: {{ number_format($tar->estimated_total,2) }}</li>
    <li>Status: {{ ucfirst($tar->status) }}</li>
  </ul>
  <p>Regards,<br/>TAR System</p>
</body>
</html>

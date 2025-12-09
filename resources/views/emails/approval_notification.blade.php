<!doctype html>
<html>
<body>
  <p>Hello {{ $notifiable->name }},</p>
  <p>A travel request <strong>{{ $tar->tar_id }}</strong> requires your attention.</p>
  <p><a href="{{ route('travel-requests.show',$tar) }}">Open request</a></p>
  <p>Regards,<br/>TAR System</p>
</body>
</html>

@extends('layouts.app')
@section('header','Verify Your Email')

@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded shadow">
  <p>Please verify your email. Check your inbox for a verification link.</p>
  <form method="POST" action="{{ route('verification.resend') }}">@csrf<button class="mt-4 px-4 py-2 bg-blue-600 text-white rounded">Resend verification email</button></form>
</div>
@endsection

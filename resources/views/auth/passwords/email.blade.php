@extends('layouts.app')
@section('header','Reset Password')

@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded shadow">
  @if(session('status'))<div class="mb-4 text-green-600">{{ session('status') }}</div>@endif
  <form method="POST" action="{{ route('password.email') }}">@csrf
    <div class="mb-4"><label class="block text-sm">Email</label><input name="email" type="email" class="mt-1 block w-full" required></div>
    <div class="flex justify-end"><button class="px-4 py-2 bg-blue-600 text-white rounded">Send reset link</button></div>
  </form>
</div>
@endsection

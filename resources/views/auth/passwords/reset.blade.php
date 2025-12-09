@extends('layouts.app')
@section('header','Reset Password')

@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded shadow">
  <form method="POST" action="{{ route('password.update') }}">@csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <div class="mb-4"><label class="block text-sm">Email</label><input name="email" type="email" value="{{ $email ?? old('email') }}" class="mt-1 block w-full" required></div>
    <div class="mb-4"><label class="block text-sm">Password</label><input name="password" type="password" class="mt-1 block w-full" required></div>
    <div class="mb-4"><label class="block text-sm">Confirm Password</label><input name="password_confirmation" type="password" class="mt-1 block w-full" required></div>
    <div class="flex justify-end"><button class="px-4 py-2 bg-green-600 text-white rounded">Reset password</button></div>
  </form>
</div>
@endsection

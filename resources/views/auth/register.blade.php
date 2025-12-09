@extends('layouts.app')
@section('header','Create an account')

@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded shadow">
  <form method="POST" action="{{ route('register') }}">@csrf
    <div class="mb-4"><label class="block text-sm">Name</label><input name="name" class="mt-1 block w-full" required></div>
    <div class="mb-4"><label class="block text-sm">Email</label><input name="email" type="email" class="mt-1 block w-full" required></div>
    <div class="mb-4"><label class="block text-sm">Password</label><input name="password" type="password" class="mt-1 block w-full" required></div>
    <div class="mb-4"><label class="block text-sm">Confirm Password</label><input name="password_confirmation" type="password" class="mt-1 block w-full" required></div>
    <div class="flex justify-end"><button class="px-4 py-2 bg-green-600 text-white rounded">Create account</button></div>
  </form>
</div>
@endsection

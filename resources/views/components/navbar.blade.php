{{-- resources/views/components/navbar.blade.php --}}
<nav class="bg-white border-b">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    <div class="flex justify-between h-14 items-center">
      <div class="flex items-center gap-4">
        <a href="{{ route('dashboard') }}" class="text-lg font-bold">{{ config('app.name') }}</a>
        <div class="hidden md:flex items-center space-x-3 text-sm text-gray-600">
          <a href="{{ route('travel-requests.index') }}" class="hover:text-sky-600">Travel Requests</a>
          <a href="#" class="hover:text-sky-600">Expenses</a>
        </div>
      </div>

      <div class="flex items-center gap-3">
        @auth
          <span class="text-sm text-gray-700 hidden sm:inline">Hi, {{ auth()->user()->name }}</span>
          <form method="POST" action="{{ route('logout') }}">@csrf<button class="text-sm px-3 py-1 rounded hover:bg-gray-100">Logout</button></form>
        @endauth
      </div>
    </div>
  </div>
</nav>

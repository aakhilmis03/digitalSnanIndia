<!-- @extends('layouts.app') -->

@section('title', 'Admin Login')

@section('content')
<div class="min-h-[calc(100vh-80px)] flex items-center justify-center px-4 py-12 bg-gray-50">
  <div class="w-full max-w-md bg-white shadow-lg rounded-xl p-8">
    <div class="text-center mb-8">
      <h1 class="text-2xl font-semibold text-gray-900">Admin Portal</h1>
      <p class="text-gray-600 mt-2">Sign in with the provided credentials to manage bookings.</p>
    </div>

    @if (session('status'))
    <div class="mb-6 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-800">
      {{ session('status') }}
    </div>
    @endif

    @if ($errors->any())
    <div class="mb-6 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
      <strong class="font-semibold">Login failed:</strong>
      <span>{{ $errors->first() }}</span>
    </div>
    @endif

    <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-6">
      @csrf

      <div>
        <label for="login_id" class="block text-sm font-medium text-gray-700">Login ID</label>
        <input type="text" id="login_id" name="login_id" value="{{ old('login_id') }}" required
          class="mt-1 block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 focus:border-green-500 focus:ring-green-500"
          placeholder="Enter admin login ID">
      </div>

      <div>
        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
        <input type="password" id="password" name="password" required
          class="mt-1 block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 focus:border-green-500 focus:ring-green-500"
          placeholder="Enter password">
      </div>

      <button type="submit"
        class="w-full inline-flex justify-center rounded-lg bg-green-600 px-4 py-2.5 text-white font-semibold shadow hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
        Sign in
      </button>
    </form>
  </div>
</div>
@endsection


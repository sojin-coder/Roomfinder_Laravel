@extends('layouts.app')
@section('title', 'Login - RoomFinder')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4 py-12">
  <div class="w-full max-w-md">
    <div class="flex flex-col items-center mb-8">
      <div class="w-14 h-14 rounded-2xl bg-yellow-400 text-black grid place-items-center font-black text-2xl">R</div>
      <h1 class="mt-4 text-3xl font-extrabold">Room<span class="text-yellow-400">Finder</span></h1>
    </div>

    <div class="rounded-2xl border border-zinc-800 bg-zinc-900/60 p-6">
      <h2 class="text-2xl font-bold mb-4">Welcome back</h2>

      <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <div>
          <label class="text-sm text-gray-400">Email</label>
          <input type="email" name="email" value="{{ old('email') }}" required
                 class="mt-1 w-full px-4 py-3 rounded-xl bg-black border border-zinc-800 focus:border-yellow-400 outline-none">
        </div>
        <div>
          <label class="text-sm text-gray-400">Password</label>
          <input type="password" name="password" required
                 class="mt-1 w-full px-4 py-3 rounded-xl bg-black border border-zinc-800 focus:border-yellow-400 outline-none">
        </div>
        <button class="w-full py-3 rounded-xl bg-yellow-400 text-black font-bold hover:bg-yellow-300">
          Sign In
        </button>
      </form>

      <p class="mt-6 text-center text-sm text-gray-400">
        No account? <a href="{{ route('register') }}" class="text-yellow-400">Register</a>
      </p>
    </div>
  </div>
</div>
@endsection
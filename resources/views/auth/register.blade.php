@extends('layouts.app')
@section('title', 'Register - RoomFinder')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4 py-12">
  <div class="w-full max-w-md">
    <div class="rounded-2xl border border-zinc-800 bg-zinc-900/60 p-6">
      <h2 class="text-2xl font-bold mb-4">Create Account</h2>

      <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <input name="name" placeholder="Full Name" required class="w-full px-4 py-3 rounded-xl bg-black border border-zinc-800 focus:border-yellow-400 outline-none">
        <input name="email" type="email" placeholder="Email" required class="w-full px-4 py-3 rounded-xl bg-black border border-zinc-800 focus:border-yellow-400 outline-none">
        <select name="role" class="w-full px-4 py-3 rounded-xl bg-black border border-zinc-800 focus:border-yellow-400 outline-none">
          <option value="student">🎓 Student</option>
          <option value="owner">🏠 Owner</option>
        </select>
        <input name="password" type="password" placeholder="Password" required class="w-full px-4 py-3 rounded-xl bg-black border border-zinc-800 focus:border-yellow-400 outline-none">
        <input name="password_confirmation" type="password" placeholder="Confirm Password" required class="w-full px-4 py-3 rounded-xl bg-black border border-zinc-800 focus:border-yellow-400 outline-none">
        <input name="phone" placeholder="Phone (optional)" class="w-full px-4 py-3 rounded-xl bg-black border border-zinc-800 focus:border-yellow-400 outline-none">
        <input name="telegram" placeholder="Telegram (optional)" class="w-full px-4 py-3 rounded-xl bg-black border border-zinc-800 focus:border-yellow-400 outline-none">
        <button class="w-full py-3 rounded-xl bg-yellow-400 text-black font-bold hover:bg-yellow-300">
          Create Account
        </button>
      </form>

      <p class="mt-6 text-center text-sm text-gray-400">
        Have account? <a href="{{ route('login') }}" class="text-yellow-400">Login</a>
      </p>
    </div>
  </div>
</div>
@endsection
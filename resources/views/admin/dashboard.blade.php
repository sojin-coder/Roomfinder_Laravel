@extends('layouts.app')
@section('title', 'Admin Dashboard')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-10">
  <h1 class="text-3xl font-extrabold mb-6">Admin <span class="text-yellow-400">Dashboard</span></h1>

  <h2 class="text-xl font-bold mb-4">Pending Rooms ({{ $pending->count() }})</h2>

  @forelse($pending as $room)
    <div class="rounded-2xl border border-zinc-800 bg-zinc-900/60 p-4 mb-3 flex justify-between items-center">
      <div>
        <b>{{ $room->title }}</b> – ${{ $room->price }}
        <div class="text-sm text-gray-400">Owner: {{ $room->owner->name }}</div>
      </div>
      <div class="flex gap-2">
        <form method="POST" action="{{ route('admin.approve', $room) }}">
          @csrf @method('PATCH')
          <button class="px-3 py-1.5 rounded-lg bg-green-500/20 text-green-400 border border-green-500/40">Approve</button>
        </form>
        <form method="POST" action="{{ route('admin.reject', $room) }}">
          @csrf @method('PATCH')
          <button class="px-3 py-1.5 rounded-lg bg-red-500/20 text-red-400 border border-red-500/40">Reject</button>
        </form>
      </div>
    </div>
  @empty
    <p class="text-gray-400">No pending rooms.</p>
  @endforelse
  <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
  <h1 class="text-3xl md:text-4xl font-extrabold">
    Admin <span class="text-yellow-400">Dashboard</span>
  </h1>
  <a href="{{ route('admin.settings') }}"
     class="px-5 py-2.5 rounded-xl bg-yellow-400 text-black font-semibold hover:bg-yellow-300 transition">
    ⚙️ Settings
  </a>
</div>
</div>
@endsection
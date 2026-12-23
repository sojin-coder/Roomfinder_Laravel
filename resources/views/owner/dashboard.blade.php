@extends('layouts.app')
@section('title', 'Owner Dashboard')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-10">
  <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
    <div>
      <h1 class="text-3xl md:text-4xl font-extrabold">
        Owner <span class="text-yellow-400">Dashboard</span>
      </h1>
      <p class="text-gray-400 mt-1">Welcome back, {{ auth()->user()->name }} 👋</p>
    </div>
    <a href="{{ route('owner.rooms.create') }}"
       class="px-5 py-2.5 rounded-xl bg-yellow-400 text-black font-semibold hover:bg-yellow-300">
      + New Room
    </a>
  </div>

  {{-- Stats --}}
  <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-8">
    <div class="rounded-2xl border border-zinc-800 bg-zinc-900/60 p-4">
      <p class="text-xs text-gray-500">Total Rooms</p>
      <p class="text-2xl font-extrabold text-white">{{ $stats['total'] }}</p>
    </div>
    <div class="rounded-2xl border border-yellow-500/30 bg-yellow-500/5 p-4">
      <p class="text-xs text-yellow-400">Pending</p>
      <p class="text-2xl font-extrabold text-yellow-400">{{ $stats['pending'] }}</p>
    </div>
    <div class="rounded-2xl border border-green-500/30 bg-green-500/5 p-4">
      <p class="text-xs text-green-400">Approved</p>
      <p class="text-2xl font-extrabold text-green-400">{{ $stats['approved'] }}</p>
    </div>
    <div class="rounded-2xl border border-red-500/30 bg-red-500/5 p-4">
      <p class="text-xs text-red-400">Rejected</p>
      <p class="text-2xl font-extrabold text-red-400">{{ $stats['rejected'] }}</p>
    </div>
  </div>

  <h2 class="text-xl font-bold mb-4">My Rooms ({{ $rooms->count() }})</h2>

  <div class="grid md:grid-cols-2 gap-5">
    @forelse($rooms as $room)
      <div class="rounded-2xl border border-zinc-800 bg-zinc-900/60 overflow-hidden">
        @php $img = $room->images->first()?->url; @endphp
        @if($img)
          <img src="{{ $img }}" class="h-44 w-full object-cover">
        @else
          <div class="h-44 grid place-items-center text-zinc-700 text-4xl">🏚️</div>
        @endif

        <div class="p-4">
          <div class="flex justify-between">
            <h3 class="font-bold">{{ $room->title }}</h3>
            <span class="text-yellow-400 font-bold">${{ $room->price }}</span>
          </div>
          <p class="text-sm text-gray-400">📍 {{ $room->address }}</p>

          <div class="mt-2 flex flex-wrap gap-2 text-xs">
            <span class="px-2 py-1 rounded-full border
              {{ $room->approval_status === 'approved' ? 'border-green-500/40 text-green-400 bg-green-500/10' :
                 ($room->approval_status === 'pending' ? 'border-yellow-500/40 text-yellow-400 bg-yellow-500/10' :
                 'border-red-500/40 text-red-400 bg-red-500/10') }}">
              {{ $room->approval_status }}
            </span>
            <span class="px-2 py-1 rounded-full {{ $room->status === 'available' ? 'bg-yellow-400 text-black' : 'bg-zinc-700 text-gray-300' }}">
              {{ $room->status }}
            </span>
          </div>

          <p class="text-xs mt-2 text-gray-500">
            📐 {{ $room->size ?? '—' }} • 💧 {{ $room->water_price ?? '—' }} • ⚡ {{ $room->electric_price ?? '—' }}
          </p>

          <div class="mt-3 flex flex-wrap gap-2">
            <a href="{{ route('owner.rooms.edit', $room) }}"
               class="px-3 py-1.5 rounded-lg bg-zinc-800 text-sm hover:bg-zinc-700">
              ✏️ Edit
            </a>

            <a href="{{ route('rooms.show', $room) }}"
               class="px-3 py-1.5 rounded-lg bg-zinc-800 text-sm hover:bg-zinc-700">
              👁️ View
            </a>

            <form method="POST" action="{{ route('owner.rooms.destroy', $room) }}" onsubmit="return confirm('Delete this room?')">
              @csrf @method('DELETE')
              <button class="px-3 py-1.5 rounded-lg bg-red-500/20 text-red-400 border border-red-500/40 text-sm">
                🗑️ Delete
              </button>
            </form>
          </div>
        </div>
      </div>
    @empty
      <div class="col-span-full rounded-2xl border border-dashed border-zinc-800 p-10 text-center text-gray-400">
        <p class="text-5xl mb-3">🏠</p>
        <p>You haven't created any room yet.</p>
        <a href="{{ route('owner.rooms.create') }}"
           class="inline-block mt-4 px-5 py-2 rounded-xl bg-yellow-400 text-black font-semibold hover:bg-yellow-300">
          + Create your first room
        </a>
      </div>
    @endforelse
  </div>
</div>
@endsection
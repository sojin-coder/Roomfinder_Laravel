@extends('layouts.app')
@section('title', 'My Favorites')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-10">
  <h1 class="text-3xl font-extrabold mb-6">My <span class="text-yellow-400">Favorites</span></h1>

  <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
    @forelse($rooms as $room)
      <a href="{{ route('rooms.show', $room) }}" class="rounded-2xl overflow-hidden bg-zinc-900 border border-zinc-800">
        @php $img = $room->images->first()?->url; @endphp
        @if($img)
          <img src="{{ $img }}" class="h-40 w-full object-cover">
        @else
          <div class="h-40 grid place-items-center text-zinc-700 text-4xl">🏚️</div>
        @endif
        <div class="p-4">
          <h3 class="font-bold">{{ $room->title }}</h3>
          <p class="text-yellow-400">${{ $room->price }}/mo</p>
        </div>
      </a>
    @empty
      <p class="text-gray-400">No favorites yet.</p>
    @endforelse
  </div>
</div>
@endsection
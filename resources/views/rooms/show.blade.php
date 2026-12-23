@extends('layouts.app')
@section('title', $room->title)

@section('content')
<div class="max-w-5xl mx-auto px-6 py-10">
  <h1 class="text-3xl font-extrabold">{{ $room->title }}</h1>
  <p class="text-gray-400">📍 {{ $room->address }}</p>
  <p class="text-3xl text-yellow-400 font-extrabold mt-2">${{ $room->price }}<span class="text-sm text-gray-500">/mo</span></p>

  <div class="mt-6 grid grid-cols-2 md:grid-cols-4 gap-2">
    @forelse($room->images as $img)
      <img src="{{ $img->url }}" class="h-40 w-full object-cover rounded-xl border border-zinc-800">
    @empty
      <div class="col-span-full h-40 rounded-xl bg-zinc-900 grid place-items-center text-zinc-700 text-4xl">🏚️</div>
    @endforelse
  </div>

  <div class="mt-6 grid sm:grid-cols-3 gap-3">
    <div class="rounded-xl bg-zinc-900 border border-zinc-800 px-4 py-3">
      <p class="text-xs text-gray-500">Room Size</p>
      <p class="font-semibold">{{ $room->size ?? '—' }}</p>
    </div>
    <div class="rounded-xl bg-zinc-900 border border-zinc-800 px-4 py-3">
      <p class="text-xs text-gray-500">💧 Water</p>
      <p class="text-yellow-400 font-semibold">{{ $room->water_price ? '$'.$room->water_price : '—' }}</p>
    </div>
    <div class="rounded-xl bg-zinc-900 border border-zinc-800 px-4 py-3">
      <p class="text-xs text-gray-500">⚡ Electric</p>
      <p class="text-yellow-400 font-semibold">{{ $room->electric_price ?? '—' }}</p>
    </div>
  </div>

  <div class="mt-6 rounded-2xl bg-zinc-900/60 border border-zinc-800 p-5">
    <h3 class="font-bold text-yellow-400 mb-2">Description</h3>
    <p class="text-gray-300 whitespace-pre-line">{{ $room->description }}</p>
  </div>

  @auth
    <form method="POST" action="{{ route('favorite.toggle', $room) }}" class="mt-6">
      @csrf
      <button class="px-5 py-2.5 rounded-xl bg-yellow-400 text-black font-semibold hover:bg-yellow-300">
        ♥ Favorite / Unfavorite
      </button>
    </form>
  @endauth

  <div class="mt-6 rounded-2xl bg-zinc-900/60 border border-zinc-800 p-5">
    <h3 class="font-bold text-yellow-400 mb-3">Owner Contact</h3>
    <div class="grid sm:grid-cols-3 gap-3 text-sm">
      <p><span class="text-gray-500">Name:</span> {{ $room->owner->name }}</p>
      <p><span class="text-gray-500">Phone:</span> {{ $room->owner->phone ?? 'N/A' }}</p>
      <p><span class="text-gray-500">Telegram:</span> {{ $room->owner->telegram ?? 'N/A' }}</p>
    </div>
  </div>

  <div id="map" class="mt-6 rounded-2xl overflow-hidden border border-zinc-800 dark-map" style="height: 400px;"></div>
</div>

<script>
  const map = L.map('map').setView([{{ $room->latitude }}, {{ $room->longitude }}], 15);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution:'&copy; OSM' }).addTo(map);
  L.marker([{{ $room->latitude }}, {{ $room->longitude }}]).addTo(map).bindPopup(@json($room->title));
</script>
@endsection
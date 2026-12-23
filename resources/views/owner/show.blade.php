@extends('layouts.app')
@section('title', $room->title . ' — RoomFinder')

@section('content')
<div class="max-w-6xl mx-auto px-4 md:px-6 py-10">

  {{-- Back button --}}
  <a href="{{ route('home') }}"
     class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-yellow-400 mb-6">
    ← Back to Home
  </a>

  {{-- HEADER --}}
  <div class="flex flex-wrap items-start justify-between gap-4">
    <div>
      <div class="flex items-center gap-2 mb-2">
        <span class="px-2 py-1 rounded-full text-xs font-semibold
          {{ $room->room_type === 'shared' ? 'bg-blue-500/90 text-white' : 'bg-green-500/90 text-black' }}">
          {{ $room->room_type === 'shared' ? '👥 Shared' : '🛏️ Single' }}
        </span>
        @if($room->approval_status === 'pending')
          <span class="px-2 py-1 rounded-full text-xs font-semibold bg-yellow-500/20 text-yellow-400 border border-yellow-500/40">
            ⏳ Pending Approval
          </span>
        @endif
        @if($room->status === 'rented')
          <span class="px-2 py-1 rounded-full text-xs font-semibold bg-red-500/20 text-red-400 border border-red-500/40">
            🔒 Rented
          </span>
        @else
          <span class="px-2 py-1 rounded-full text-xs font-semibold bg-green-500/20 text-green-400 border border-green-500/40">
            ✅ Available
          </span>
        @endif
      </div>

      <h1 class="text-3xl md:text-4xl font-extrabold">{{ $room->title }}</h1>
      <p class="text-gray-400 mt-1">📍 {{ $room->address }}</p>
      @if($room->area)
        <p class="text-sm text-gray-500">🗺️ {{ $room->area }}</p>
      @endif
    </div>

    <div class="text-right">
      <p class="text-3xl md:text-4xl font-extrabold text-yellow-400">
        ${{ $room->price }}
        <span class="text-sm text-gray-500 font-normal">/month</span>
      </p>
      @if($distance)
        <p class="text-sm text-yellow-400 mt-1">
          🏫 {{ number_format($distance, 1) }} km from school
        </p>
      @endif
    </div>
  </div>

  {{-- IMAGE GALLERY --}}
  <div class="mt-6">
    @if($room->images->count() > 0)
      {{-- Main image --}}
      <div class="rounded-2xl overflow-hidden border border-zinc-800 bg-black">
        <img id="mainImage"
             src="{{ $room->images->first()->url }}"
             alt="{{ $room->title }}"
             class="w-full h-[420px] object-cover">
      </div>

      {{-- Thumbnails --}}
      @if($room->images->count() > 1)
        <div class="mt-3 grid grid-cols-4 md:grid-cols-6 gap-2">
          @foreach($room->images as $i => $img)
            <img src="{{ $img->url }}"
                 onclick="document.getElementById('mainImage').src='{{ $img->url }}'"
                 class="h-20 w-full object-cover rounded-xl border border-zinc-800 cursor-pointer
                        hover:border-yellow-400 transition {{ $i === 0 ? 'ring-2 ring-yellow-400' : '' }}">
          @endforeach
        </div>
      @endif
    @else
      <div class="rounded-2xl h-[420px] bg-zinc-900 border border-zinc-800 grid place-items-center text-zinc-700 text-6xl">
        🏚️
      </div>
    @endif
  </div>

  {{-- INFO GRID --}}
  <div class="mt-6 grid sm:grid-cols-2 lg:grid-cols-4 gap-3">
    <div class="rounded-xl bg-zinc-900 border border-zinc-800 px-4 py-3">
      <p class="text-xs text-gray-500">📐 Room Size</p>
      <p class="font-semibold text-white">{{ $room->size ?? '—' }}</p>
    </div>
    <div class="rounded-xl bg-zinc-900 border border-zinc-800 px-4 py-3">
      <p class="text-xs text-gray-500">💧 Water Price</p>
      <p class="text-yellow-400 font-semibold">
        {{ $room->water_price ? '$'.$room->water_price : '—' }}
      </p>
    </div>
    <div class="rounded-xl bg-zinc-900 border border-zinc-800 px-4 py-3">
      <p class="text-xs text-gray-500">⚡ Electric Price</p>
      <p class="text-yellow-400 font-semibold">
        {{ $room->electric_price ?? '—' }}
      </p>
    </div>
    <div class="rounded-xl bg-zinc-900 border border-zinc-800 px-4 py-3">
      <p class="text-xs text-gray-500">📶 Wi-Fi</p>
      <p class="font-semibold {{ $room->wifi ? 'text-green-400' : 'text-gray-500' }}">
        {{ $room->wifi ? 'Available' : 'Not available' }}
      </p>
    </div>
  </div>

  {{-- AMENITIES --}}
  <div class="mt-4 flex flex-wrap gap-2">
    @if($room->wifi)
      <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-green-500/10 border border-green-500/30 text-green-400 text-sm">
        📶 Wi-Fi
      </span>
    @else
      <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-zinc-900 border border-zinc-800 text-gray-500 text-sm">
        📶 No Wi-Fi
      </span>
    @endif

    @if($room->parking)
      <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-blue-500/10 border border-blue-500/30 text-blue-400 text-sm">
        🅿️ Parking
      </span>
    @else
      <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-zinc-900 border border-zinc-800 text-gray-500 text-sm">
        🅿️ No Parking
      </span>
    @endif
  </div>

  {{-- DESCRIPTION --}}
  <div class="mt-6 rounded-2xl bg-zinc-900/60 border border-zinc-800 p-5">
    <h3 class="font-bold text-yellow-400 mb-2">Description</h3>
    <p class="text-gray-300 whitespace-pre-line">{{ $room->description }}</p>
  </div>

  {{-- OWNER CONTACT --}}
  <div class="mt-6 rounded-2xl bg-zinc-900/60 border border-zinc-800 p-5">
    <h3 class="font-bold text-yellow-400 mb-3">Owner Contact</h3>
    <div class="grid sm:grid-cols-3 gap-3 text-sm">
      <p><span class="text-gray-500">Name:</span> {{ $room->owner->name ?? 'N/A' }}</p>
      <p>
        <span class="text-gray-500">Phone:</span>
        @if($room->owner->phone)
          <a href="tel:{{ $room->owner->phone }}" class="text-yellow-400 hover:underline">
            {{ $room->owner->phone }}
          </a>
        @else
          N/A
        @endif
      </p>
      <p>
        <span class="text-gray-500">Telegram:</span>
        @if($room->owner->telegram)
          <a href="https://t.me/{{ ltrim($room->owner->telegram, '@') }}"
             target="_blank" class="text-yellow-400 hover:underline">
            {{ $room->owner->telegram }}
          </a>
        @else
          N/A
        @endif
      </p>
    </div>
  </div>

  {{-- ACTIONS --}}
  <div class="mt-6 flex flex-wrap gap-3">
    @auth
      @if(auth()->user()->role === 'student')
        <form method="POST" action="{{ route('favorite.toggle', $room) }}">
          @csrf
          <button class="px-5 py-2.5 rounded-xl bg-yellow-400 text-black font-semibold hover:bg-yellow-300">
            ♥ Favorite / Unfavorite
          </button>
        </form>
      @endif

      @if(auth()->user()->role === 'owner' && auth()->user()->id === $room->user_id)
        <a href="{{ route('owner.rooms.edit', $room) }}"
           class="px-5 py-2.5 rounded-xl bg-zinc-800 text-white font-semibold hover:bg-zinc-700">
          ✏️ Edit Room
        </a>
      @endif
    @else
      <a href="{{ route('login') }}"
         class="px-5 py-2.5 rounded-xl bg-yellow-400 text-black font-semibold hover:bg-yellow-300">
        Login to Contact Owner
      </a>
    @endauth
  </div>

  {{-- MAP --}}
  <div class="mt-8">
    <div class="rounded-2xl overflow-hidden border border-zinc-800">
      <div class="bg-zinc-900 px-4 py-2 flex items-center gap-2 border-b border-zinc-800">
        <span class="w-2 h-2 rounded-full bg-yellow-400"></span>
        <span class="text-sm font-medium text-gray-300">Location</span>
      </div>
      <div id="map" class="dark-map" style="height: 400px;"></div>
    </div>
  </div>
</div>

<script>
  const map = L.map('map').setView([{{ $room->latitude }}, {{ $room->longitude }}], 15);

  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
  }).addTo(map);

  const yellowIcon = L.icon({
    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-yellow.png',
    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
    iconSize: [25, 41], iconAnchor: [12, 41],
    popupAnchor: [1, -34], shadowSize: [41, 41],
  });

  L.marker([{{ $room->latitude }}, {{ $room->longitude }}], { icon: yellowIcon })
    .addTo(map)
    .bindPopup(`<b>{{ $room->title }}</b><br><span style="color:#facc15;font-weight:bold">${{ $room->price }}/mo</span>`)
    .openPopup();
</script>
@endsection
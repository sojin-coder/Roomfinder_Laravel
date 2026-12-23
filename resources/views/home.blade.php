@extends('layouts.app')
@section('title', 'RoomFinder — Find Your Perfect Room')

@section('content')

{{-- ================= HERO SECTION ================= --}}
<section class="relative overflow-hidden border-b border-zinc-800">
  {{-- Background glow --}}
  <div class="pointer-events-none absolute -top-40 -left-40 w-[500px] h-[500px] bg-yellow-400/10 rounded-full blur-3xl"></div>
  <div class="pointer-events-none absolute -bottom-40 -right-40 w-[500px] h-[500px] bg-yellow-400/10 rounded-full blur-3xl"></div>

  <div class="relative max-w-7xl mx-auto px-4 md:px-6 py-16 md:py-24">
    <div class="grid lg:grid-cols-2 gap-10 items-center">

      {{-- Left: Text --}}
      <div>
        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-yellow-400/10 border border-yellow-400/30 text-yellow-400 text-xs font-semibold mb-5">
          🏠 #1 Room Finder in Cambodia
        </span>

        <h1 class="text-4xl md:text-6xl font-extrabold leading-tight tracking-tight">
          Find a place<br>
          you will call<br>
          <span class="text-yellow-400">home</span> 🏡
        </h1>

        <p class="mt-5 text-gray-400 text-lg max-w-md">
          Thousands of diverse offers, so you can be sure to find something for you!
        </p>

        {{-- Mini stats --}}
        <div class="mt-8 flex flex-wrap gap-6">
          <div>
            <p class="text-2xl font-extrabold text-yellow-400">{{ $rooms->count() }}+</p>
            <p class="text-xs text-gray-500">Available Rooms</p>
          </div>
          <div>
            <p class="text-2xl font-extrabold text-yellow-400">{{ $schools->count() }}</p>
            <p class="text-xs text-gray-500">Schools</p>
          </div>
          <div>
            <p class="text-2xl font-extrabold text-yellow-400">{{ $areas->count() }}</p>
            <p class="text-xs text-gray-500">Areas</p>
          </div>
        </div>
      </div>

      {{-- Right: Illustration / Image --}}
      <div class="relative hidden lg:block">
        <div class="relative w-full h-[420px]">
          {{-- Decorative circle --}}
          <div class="absolute inset-0 rounded-full bg-yellow-400/5 border border-yellow-400/20"></div>
          <div class="absolute inset-8 rounded-full bg-yellow-400/10"></div>

          {{-- Building icon --}}
          <div class="absolute inset-0 grid place-items-center">
            <div class="text-center">
              <div class="text-8xl">🏢</div>
              <p class="mt-3 text-yellow-400 font-bold">RoomFinder</p>
              <p class="text-xs text-gray-500">Find. Compare. Move in.</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- ================= SEARCH BOX ================= --}}
    <form method="GET" action="{{ route('home') }}"
          class="mt-12 rounded-2xl border border-zinc-800 bg-zinc-900/80 backdrop-blur p-4 md:p-5 shadow-2xl shadow-yellow-500/5">
      <div class="grid grid-cols-1 md:grid-cols-12 gap-3">

        {{-- School --}}
        <div class="md:col-span-3">
          <label class="text-xs text-gray-500 mb-1 block">🏫 School / University</label>
          <select name="school_id"
                  class="w-full px-4 py-3 rounded-xl bg-black border border-zinc-800 focus:border-yellow-400 outline-none text-sm">
            <option value="">All Schools</option>
            @foreach($schools as $s)
              <option value="{{ $s->id }}" {{ request('school_id') == $s->id ? 'selected' : '' }}>
                {{ $s->name }}
              </option>
            @endforeach
          </select>
        </div>

        {{-- Area --}}
        <div class="md:col-span-2">
          <label class="text-xs text-gray-500 mb-1 block">📍 Area</label>
          <select name="area"
                  class="w-full px-4 py-3 rounded-xl bg-black border border-zinc-800 focus:border-yellow-400 outline-none text-sm">
            <option value="">All Areas</option>
            @foreach($areas as $a)
              <option value="{{ $a }}" {{ request('area') == $a ? 'selected' : '' }}>{{ $a }}</option>
            @endforeach
          </select>
        </div>

        {{-- Room type --}}
        <div class="md:col-span-2">
          <label class="text-xs text-gray-500 mb-1 block">🛏️ Room Type</label>
          <select name="room_type"
                  class="w-full px-4 py-3 rounded-xl bg-black border border-zinc-800 focus:border-yellow-400 outline-none text-sm">
            <option value="">All Types</option>
            <option value="single" {{ request('room_type')=='single'?'selected':'' }}>Single</option>
            <option value="shared" {{ request('room_type')=='shared'?'selected':'' }}>Shared</option>
          </select>
        </div>

        {{-- Search input --}}
        <div class="md:col-span-3">
          <label class="text-xs text-gray-500 mb-1 block">🔍 Search</label>
          <input name="q" value="{{ request('q') }}" placeholder="Title or address..."
                 class="w-full px-4 py-3 rounded-xl bg-black border border-zinc-800 focus:border-yellow-400 outline-none text-sm">
        </div>

        {{-- Search button --}}
        <div class="md:col-span-2 flex items-end">
          <button class="w-full px-6 py-3 rounded-xl bg-yellow-400 text-black font-bold hover:bg-yellow-300 transition">
            Search
          </button>
        </div>
      </div>

      {{-- Second row: price + amenities --}}
      <div class="mt-3 grid grid-cols-1 md:grid-cols-12 gap-3">
        <div class="md:col-span-3">
          <label class="text-xs text-gray-500 mb-1 block">💵 Min Price ($)</label>
          <input name="min_price" value="{{ request('min_price') }}" type="number" placeholder="0"
                 class="w-full px-4 py-3 rounded-xl bg-black border border-zinc-800 focus:border-yellow-400 outline-none text-sm">
        </div>
        <div class="md:col-span-3">
          <label class="text-xs text-gray-500 mb-1 block">💵 Max Price ($)</label>
          <input name="max_price" value="{{ request('max_price') }}" type="number" placeholder="500"
                 class="w-full px-4 py-3 rounded-xl bg-black border border-zinc-800 focus:border-yellow-400 outline-none text-sm">
        </div>

        <div class="md:col-span-6 flex items-end gap-4">
          <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="wifi" value="1" {{ request('wifi')?'checked':'' }}
                   class="accent-yellow-400 w-4 h-4">
            <span class="text-sm text-gray-300">📶 Wi-Fi</span>
          </label>
          <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="parking" value="1" {{ request('parking')?'checked':'' }}
                   class="accent-yellow-400 w-4 h-4">
            <span class="text-sm text-gray-300">🅿️ Parking</span>
          </label>
          <a href="{{ route('home') }}" class="ml-auto text-sm text-gray-400 hover:text-yellow-400">Reset</a>
        </div>
      </div>
    </form>
  </div>
</section>

{{-- ================= RESULTS SECTION ================= --}}
<section class="max-w-7xl mx-auto px-4 md:px-6 py-12">

  {{-- Selected school banner --}}
  @if($selectedSchool)
    <div class="mb-6 rounded-xl border border-yellow-400/30 bg-yellow-400/5 px-4 py-3 text-sm">
      🏫 Showing rooms near <b class="text-yellow-400">{{ $selectedSchool->name }}</b>
      — {{ $rooms->count() }} result(s)
    </div>
  @endif

  {{-- Section header --}}
  <div class="flex items-end justify-between mb-6">
    <div>
      <h2 class="text-3xl font-extrabold">
        Promoted <span class="text-yellow-400">Offers</span>
      </h2>
      <p class="text-gray-500 text-sm mt-1">
        {{ $rooms->count() }} room(s) found
      </p>
    </div>
  </div>

  <div class="grid lg:grid-cols-12 gap-6">

    {{-- ROOM CARDS --}}
    <div class="lg:col-span-7">
      @if($rooms->isEmpty())
        <div class="rounded-2xl border border-dashed border-zinc-800 p-10 text-center text-gray-400">
          <p class="text-5xl mb-3">🏚️</p>
          <p class="font-medium">No rooms found.</p>
          <p class="text-sm">Try changing your filters.</p>
        </div>
      @else
        <div class="grid sm:grid-cols-2 gap-4" id="roomList">
          @foreach($rooms as $room)
            <div class="room-card group relative rounded-2xl overflow-hidden bg-zinc-900 border border-zinc-800
                        hover:border-yellow-400/60 transition-all duration-300 hover:-translate-y-1
                        hover:shadow-xl hover:shadow-yellow-400/10 cursor-pointer"
                 data-id="{{ $room->id }}"
                 data-lat="{{ $room->latitude }}"
                 data-lng="{{ $room->longitude }}"
                 data-title="{{ $room->title }}"
                 data-price="{{ $room->price }}"
                 onclick="focusRoom({{ $room->id }}, {{ $room->latitude }}, {{ $room->longitude }}, '{{ $room->title }}', {{ $room->price }})">

              {{-- Image --}}
              <div class="relative h-48 overflow-hidden bg-black">
                @php $img = $room->images->first()?->url; @endphp
                @if($img)
                  <img src="{{ $img }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                @else
                  <div class="w-full h-full grid place-items-center text-zinc-700 text-4xl">🏚️</div>
                @endif
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>

                {{-- Price badge --}}
                <div class="absolute top-3 right-3 px-3 py-1 rounded-full bg-yellow-400 text-black text-sm font-bold shadow">
                  ${{ $room->price }}<span class="text-xs font-normal">/mo</span>
                </div>

                {{-- Room type badge --}}
                <div class="absolute top-3 left-3 px-2 py-1 rounded-full text-xs font-semibold
                            {{ $room->room_type === 'shared' ? 'bg-blue-500/90 text-white' : 'bg-green-500/90 text-black' }}">
                  {{ $room->room_type === 'shared' ? '👥 Shared' : '🛏️ Single' }}
                </div>
              </div>

              {{-- Body --}}
              <div class="p-4">
                <h3 class="font-bold text-lg text-white group-hover:text-yellow-400 transition line-clamp-1">
                  {{ $room->title }}
                </h3>
                <p class="text-sm text-gray-400 mt-1 line-clamp-1">📍 {{ $room->address }}</p>

                {{-- Meta --}}
                <div class="mt-3 grid grid-cols-2 gap-2 text-xs">
                  <div class="rounded-lg bg-black border border-zinc-800 px-2.5 py-1.5 text-gray-300">
                    📐 {{ $room->size ?? '—' }}
                  </div>
                  @if(isset($room->distance))
                    <div class="rounded-lg bg-black border border-zinc-800 px-2.5 py-1.5 text-yellow-400">
                      🏫 {{ number_format($room->distance, 1) }} km
                    </div>
                  @else
                    <div class="rounded-lg bg-black border border-zinc-800 px-2.5 py-1.5 text-gray-300">
                      💧 {{ $room->water_price ? '$'.$room->water_price : '—' }}
                    </div>
                  @endif
                </div>

                {{-- Amenities --}}
                <div class="mt-2 flex gap-2">
                  @if($room->wifi)
                    <span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-green-500/10 border border-green-500/30 text-green-400 text-xs">
                      📶 Wi-Fi
                    </span>
                  @endif
                  @if($room->parking)
                    <span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-blue-500/10 border border-blue-500/30 text-blue-400 text-xs">
                      🅿️ Parking
                    </span>
                  @endif
                </div>

                <div class="mt-3 flex items-center justify-between">
                  <span class="text-yellow-400 font-semibold">
                    ${{ $room->price }}<span class="text-gray-500 text-xs font-normal">/mo</span>
                  </span>
                  <a href="{{ route('rooms.show', $room) }}"
                     class="text-xs text-gray-500 group-hover:text-yellow-400 transition">
                    View details →
                  </a>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      @endif
    </div>

    {{-- MAP --}}
    <div class="lg:col-span-5">
      <div class="sticky top-20">
        <div class="rounded-2xl overflow-hidden border border-zinc-800 shadow-2xl shadow-yellow-500/5">
          <div class="bg-zinc-900 px-4 py-2 flex items-center gap-2 border-b border-zinc-800">
            <span class="w-2 h-2 rounded-full bg-yellow-400"></span>
            <span class="text-sm font-medium text-gray-300">Map View</span>
          </div>
          <div id="map" class="dark-map" style="height: 500px;"></div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- Mobile Floating Map Button --}}
<button id="toggleMap"
        class="lg:hidden fixed bottom-6 right-6 z-40 px-5 py-3 rounded-full bg-yellow-400 text-black font-bold shadow-2xl shadow-yellow-400/30">
  🗺️ View Map
</button>

{{-- Mobile Map Modal --}}
<div id="mapModal" class="lg:hidden fixed inset-0 z-50 bg-black/90 hidden">
  <div class="absolute top-4 right-4 z-10">
    <button onclick="closeMapModal()" class="w-10 h-10 rounded-full bg-yellow-400 text-black font-bold">✕</button>
  </div>
  <div id="mapMobile" class="w-full h-full"></div>
</div>

@php
    $roomsJson = $rooms->map(function($r) {
        return [
            'id' => $r->id,
            'title' => $r->title,
            'price' => $r->price,
            'lat' => $r->latitude,
            'lng' => $r->longitude,
            'size' => $r->size,
            'wifi' => $r->wifi,
            'parking' => $r->parking,
            'distance' => $r->distance ?? null,
            'url' => route('rooms.show', $r->id),
        ];
    })->values();
@endphp

<script>
  let map, mapMobile, markers = {};
  const rooms = @json($roomsJson);
  const selectedSchool = @json($selectedSchool);

  function initMap(containerId) {
    const m = L.map(containerId).setView([11.5564, 104.9282], 12);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; OpenStreetMap contributors'
    }).addTo(m);

    const yellowIcon = L.icon({
      iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-yellow.png',
      shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
      iconSize: [25, 41], iconAnchor: [12, 41],
      popupAnchor: [1, -34], shadowSize: [41, 41],
    });

    if (selectedSchool) {
      const schoolIcon = L.icon({
        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
        iconSize: [25, 41], iconAnchor: [12, 41],
        popupAnchor: [1, -34], shadowSize: [41, 41],
      });
      L.marker([selectedSchool.latitude, selectedSchool.longitude], { icon: schoolIcon })
        .addTo(m)
        .bindPopup(`<b>🏫 ${selectedSchool.name}</b>`)
        .openPopup();
      m.setView([selectedSchool.latitude, selectedSchool.longitude], 13);
    }

    rooms.forEach(room => {
      const marker = L.marker([room.lat, room.lng], { icon: yellowIcon }).addTo(m);
      const popup = `
        <div style="min-width:180px">
          <b>${room.title}</b><br>
          <span style="color:#facc15;font-weight:bold">$${room.price}/mo</span><br>
          ${room.size ? `📐 ${room.size}<br>` : ''}
          ${room.distance ? `🏫 ${room.distance.toFixed(1)} km<br>` : ''}
          <a href="${room.url}" style="color:#facc15;font-size:12px">View details →</a>
        </div>
      `;
      marker.bindPopup(popup);
      markers[room.id] = marker;
    });

    return m;
  }

  map = initMap('map');

  function focusRoom(id, lat, lng, title, price) {
    document.querySelectorAll('.room-card').forEach(c => {
      c.classList.remove('ring-2', 'ring-yellow-400');
    });
    const card = document.querySelector(`.room-card[data-id="${id}"]`);
    if (card) card.classList.add('ring-2', 'ring-yellow-400');

    if (map) {
      map.setView([lat, lng], 15, { animate: true });
      const marker = markers[id];
      if (marker) marker.openPopup();
    }

    if (window.innerWidth < 1024) {
      openMapModal();
      if (mapMobile) {
        mapMobile.setView([lat, lng], 15, { animate: true });
        const yellowIcon = L.icon({
          iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-yellow.png',
          shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
          iconSize: [25, 41], iconAnchor: [12, 41],
          popupAnchor: [1, -34], shadowSize: [41, 41],
        });
        L.marker([lat, lng], { icon: yellowIcon }).addTo(mapMobile).bindPopup(`<b>${title}</b><br>$${price}`).openPopup();
      }
    }
  }

  function openMapModal() {
    document.getElementById('mapModal').classList.remove('hidden');
    if (!mapMobile) {
      mapMobile = initMap('mapMobile');
    }
  }

  function closeMapModal() {
    document.getElementById('mapModal').classList.add('hidden');
  }

  document.getElementById('toggleMap').addEventListener('click', openMapModal);
</script>

<style>
  .room-card img { height: 12rem; object-fit: cover; }
</style>

@endsection
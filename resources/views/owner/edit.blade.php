@extends('layouts.app')
@section('title', 'Edit Room')

@section('content')
<div class="max-w-3xl mx-auto px-6 py-10">
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-3xl font-extrabold">Edit <span class="text-yellow-400">Room</span></h1>
    <a href="{{ route('owner.dashboard') }}" class="text-sm text-gray-400 hover:text-yellow-400">
      ← Back to Dashboard
    </a>
  </div>

  <form method="POST" action="{{ route('owner.rooms.update', $room) }}"
        class="rounded-2xl border border-zinc-800 bg-zinc-900/60 p-6 grid gap-4">
    @csrf @method('PUT')

    <div class="grid md:grid-cols-2 gap-4">
      <div class="md:col-span-2">
        <label class="text-sm text-gray-400">Title</label>
        <input name="title" value="{{ old('title', $room->title) }}" required
               class="mt-1 w-full bg-black border border-zinc-800 rounded-xl px-4 py-2.5">
      </div>

      <div class="md:col-span-2">
        <label class="text-sm text-gray-400">Description</label>
        <textarea name="description" rows="3" required
                  class="mt-1 w-full bg-black border border-zinc-800 rounded-xl px-4 py-2.5">{{ old('description', $room->description) }}</textarea>
      </div>

      <div>
        <label class="text-sm text-gray-400">Price ($/month)</label>
        <input name="price" type="number" step="0.01" value="{{ old('price', $room->price) }}" required
               class="mt-1 w-full bg-black border border-zinc-800 rounded-xl px-4 py-2.5">
      </div>

      <div>
        <label class="text-sm text-gray-400">Room Size</label>
        <input name="size" value="{{ old('size', $room->size) }}"
               class="mt-1 w-full bg-black border border-zinc-800 rounded-xl px-4 py-2.5">
      </div>

      <div>
        <label class="text-sm text-gray-400">💧 Water Price ($)</label>
        <input name="water_price" type="number" step="0.01" value="{{ old('water_price', $room->water_price) }}"
               class="mt-1 w-full bg-black border border-zinc-800 rounded-xl px-4 py-2.5">
      </div>

      <div>
        <label class="text-sm text-gray-400">⚡ Electric Price</label>
        <input name="electric_price" value="{{ old('electric_price', $room->electric_price) }}"
               class="mt-1 w-full bg-black border border-zinc-800 rounded-xl px-4 py-2.5">
      </div>

      <div>
        <label class="text-sm text-gray-400">Room Type</label>
        <select name="room_type" class="mt-1 w-full bg-black border border-zinc-800 rounded-xl px-4 py-2.5">
          <option value="single" {{ $room->room_type === 'single' ? 'selected' : '' }}>🛏️ Single</option>
          <option value="shared" {{ $room->room_type === 'shared' ? 'selected' : '' }}>👥 Shared</option>
        </select>
      </div>

      <div>
        <label class="text-sm text-gray-400">Status</label>
        <select name="status" class="mt-1 w-full bg-black border border-zinc-800 rounded-xl px-4 py-2.5">
          <option value="available" {{ $room->status === 'available' ? 'selected' : '' }}>Available</option>
          <option value="rented" {{ $room->status === 'rented' ? 'selected' : '' }}>Rented</option>
        </select>
      </div>

      <div>
        <label class="text-sm text-gray-400">Area</label>
        <input name="area" value="{{ old('area', $room->area) }}"
               class="mt-1 w-full bg-black border border-zinc-800 rounded-xl px-4 py-2.5">
      </div>

      <div class="md:col-span-2">
        <label class="text-sm text-gray-400">Address</label>
        <input name="address" value="{{ old('address', $room->address) }}" required
               class="mt-1 w-full bg-black border border-zinc-800 rounded-xl px-4 py-2.5">
      </div>

      <div>
        <label class="text-sm text-gray-400">Latitude</label>
        <input name="latitude" value="{{ old('latitude', $room->latitude) }}" required
               class="mt-1 w-full bg-black border border-zinc-800 rounded-xl px-4 py-2.5">
      </div>

      <div>
        <label class="text-sm text-gray-400">Longitude</label>
        <input name="longitude" value="{{ old('longitude', $room->longitude) }}" required
               class="mt-1 w-full bg-black border border-zinc-800 rounded-xl px-4 py-2.5">
      </div>

      <div class="md:col-span-2 flex items-center gap-6">
        <label class="flex items-center gap-2 cursor-pointer">
          <input type="checkbox" name="wifi" value="1" {{ $room->wifi ? 'checked' : '' }}
                 class="accent-yellow-400 w-4 h-4">
          <span class="text-sm">📶 Wi-Fi</span>
        </label>
        <label class="flex items-center gap-2 cursor-pointer">
          <input type="checkbox" name="parking" value="1" {{ $room->parking ? 'checked' : '' }}
                 class="accent-yellow-400 w-4 h-4">
          <span class="text-sm">🅿️ Parking</span>
        </label>
      </div>
    </div>

    <div class="flex gap-3">
      <a href="{{ route('owner.dashboard') }}"
         class="px-6 py-3 rounded-xl border border-zinc-700 text-gray-300 hover:border-yellow-400">
        Cancel
      </a>
      <button class="flex-1 px-6 py-3 rounded-xl bg-yellow-400 text-black font-semibold hover:bg-yellow-300">
        Save Changes
      </button>
    </div>
  </form>

  {{-- Images Section --}}
  <div class="mt-8 rounded-2xl border border-zinc-800 bg-zinc-900/60 p-6">
    <h2 class="text-lg font-bold text-yellow-400 mb-4">Room Images</h2>

    <form method="POST" action="{{ route('owner.rooms.images', $room) }}" enctype="multipart/form-data">
      @csrf
      <label class="cursor-pointer inline-block px-5 py-2.5 rounded-xl bg-yellow-400 text-black font-semibold hover:bg-yellow-300">
        📤 Upload Images
        <input type="file" name="image[]" multiple accept="image/*" class="hidden" onchange="this.form.submit()">
      </label>
    </form>

    <div class="mt-5 grid grid-cols-2 md:grid-cols-4 gap-3">
      @forelse($room->images as $img)
        <div class="relative group">
          <img src="{{ $img->url }}" class="h-32 w-full object-cover rounded-xl border border-zinc-800">

          <form method="POST" action="{{ route('owner.rooms.images.destroy', [$room, $img->id]) }}"
                class="absolute top-2 right-2"
                onsubmit="return confirm('Delete image?')">
            @csrf @method('DELETE')
            <button class="w-7 h-7 rounded-full bg-red-500 text-white text-xs opacity-0 group-hover:opacity-100 transition">
              ✕
            </button>
          </form>
        </div>
      @empty
        <p class="text-gray-500 text-sm col-span-full">No images yet.</p>
      @endforelse
    </div>
  </div>
</div>
@endsection
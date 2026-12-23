@extends('layouts.app')
@section('title', 'Create Room')

@section('content')
<div class="max-w-3xl mx-auto px-6 py-10">
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-3xl font-extrabold">Create <span class="text-yellow-400">New Room</span></h1>
    <a href="{{ route('owner.dashboard') }}" class="text-sm text-gray-400 hover:text-yellow-400">
      ← Back to Dashboard
    </a>
  </div>

  <form method="POST" action="{{ route('owner.rooms.store') }}"
        class="rounded-2xl border border-zinc-800 bg-zinc-900/60 p-6 grid gap-4">
    @csrf

    <div class="grid md:grid-cols-2 gap-4">
      <div class="md:col-span-2">
        <label class="text-sm text-gray-400">Title</label>
        <input name="title" value="{{ old('title') }}" required
               class="mt-1 w-full bg-black border border-zinc-800 rounded-xl px-4 py-2.5 focus:border-yellow-400 outline-none">
      </div>

      <div class="md:col-span-2">
        <label class="text-sm text-gray-400">Description</label>
        <textarea name="description" rows="3" required
                  class="mt-1 w-full bg-black border border-zinc-800 rounded-xl px-4 py-2.5 focus:border-yellow-400 outline-none">{{ old('description') }}</textarea>
      </div>

      <div>
        <label class="text-sm text-gray-400">Price ($/month)</label>
        <input name="price" type="number" step="0.01" value="{{ old('price') }}" required
               class="mt-1 w-full bg-black border border-zinc-800 rounded-xl px-4 py-2.5">
      </div>

      <div>
        <label class="text-sm text-gray-400">Room Size</label>
        <input name="size" value="{{ old('size') }}" placeholder="e.g. 4m x 5m"
               class="mt-1 w-full bg-black border border-zinc-800 rounded-xl px-4 py-2.5">
      </div>

      <div>
        <label class="text-sm text-gray-400">💧 Water Price ($)</label>
        <input name="water_price" type="number" step="0.01" value="{{ old('water_price') }}"
               class="mt-1 w-full bg-black border border-zinc-800 rounded-xl px-4 py-2.5">
      </div>

      <div>
        <label class="text-sm text-gray-400">⚡ Electric Price</label>
        <input name="electric_price" value="{{ old('electric_price') }}" placeholder="e.g. $0.25/kWh or តាមតម្លៃរដ្ឋ"
               class="mt-1 w-full bg-black border border-zinc-800 rounded-xl px-4 py-2.5">
      </div>

      <div>
        <label class="text-sm text-gray-400">Room Type</label>
        <select name="room_type" class="mt-1 w-full bg-black border border-zinc-800 rounded-xl px-4 py-2.5">
          <option value="single" {{ old('room_type')==='single'?'selected':'' }}>🛏️ Single</option>
          <option value="shared" {{ old('room_type')==='shared'?'selected':'' }}>👥 Shared</option>
        </select>
      </div>

      <div>
        <label class="text-sm text-gray-400">Area</label>
        <input name="area" value="{{ old('area') }}" placeholder="e.g. Tuol Kork"
               class="mt-1 w-full bg-black border border-zinc-800 rounded-xl px-4 py-2.5">
      </div>

      <div class="md:col-span-2">
        <label class="text-sm text-gray-400">Address</label>
        <input name="address" value="{{ old('address') }}" required
               class="mt-1 w-full bg-black border border-zinc-800 rounded-xl px-4 py-2.5">
      </div>

      <div>
        <label class="text-sm text-gray-400">Latitude</label>
        <input name="latitude" value="{{ old('latitude', '11.5564') }}" required
               class="mt-1 w-full bg-black border border-zinc-800 rounded-xl px-4 py-2.5">
      </div>

      <div>
        <label class="text-sm text-gray-400">Longitude</label>
        <input name="longitude" value="{{ old('longitude', '104.9282') }}" required
               class="mt-1 w-full bg-black border border-zinc-800 rounded-xl px-4 py-2.5">
      </div>

      <div class="md:col-span-2 flex items-center gap-6">
        <label class="flex items-center gap-2 cursor-pointer">
          <input type="checkbox" name="wifi" value="1" {{ old('wifi') ? 'checked' : '' }}
                 class="accent-yellow-400 w-4 h-4">
          <span class="text-sm">📶 Wi-Fi</span>
        </label>
        <label class="flex items-center gap-2 cursor-pointer">
          <input type="checkbox" name="parking" value="1" {{ old('parking') ? 'checked' : '' }}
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
        Create Room
      </button>
    </div>
  </form>
</div>
@endsection
@extends('layouts.app')
@section('title', 'Settings — Admin')

@section('content')
<div class="max-w-4xl mx-auto px-4 md:px-6 py-10">

  {{-- Back to Dashboard --}}
  <a href="{{ route('admin.dashboard') }}"
     class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-yellow-400 mb-6">
    ← Back to Admin Dashboard
  </a>

  <h1 class="text-3xl md:text-4xl font-extrabold mb-2">
    Admin <span class="text-yellow-400">Settings</span>
  </h1>
  <p class="text-gray-400 mb-8">Update your website name, slogan and logo.</p>

  <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data"
        class="rounded-2xl border border-zinc-800 bg-zinc-900/60 backdrop-blur p-6 md:p-8 grid gap-6">
    @csrf

    {{-- Current Logo Preview --}}
    <div>
      <label class="text-sm text-gray-400">Current Logo</label>
      <div class="mt-2 flex items-center gap-4">
        <div class="w-20 h-20 rounded-2xl bg-black border border-zinc-800 grid place-items-center overflow-hidden">
          @if($setting->logo_url)
            <img src="{{ $setting->logo_url }}" alt="Logo" class="w-full h-full object-cover">
          @else
            <span class="text-3xl font-black text-yellow-400">R</span>
          @endif
        </div>

        <div class="flex-1">
          <label class="cursor-pointer inline-block px-5 py-2.5 rounded-xl bg-yellow-400 text-black font-semibold hover:bg-yellow-300 transition">
            📤 Upload New Logo
            <input type="file" name="logo" accept="image/*" class="hidden"
                   onchange="previewLogo(this)">
          </label>
          <p class="text-xs text-gray-500 mt-2">PNG, JPG, SVG — max 2MB</p>
        </div>
      </div>

      {{-- Preview --}}
      <div id="logoPreviewWrap" class="mt-3 hidden">
        <p class="text-xs text-gray-500 mb-2">Preview:</p>
        <img id="logoPreview" class="w-20 h-20 rounded-2xl object-cover border border-yellow-400/40">
      </div>
    </div>

    {{-- Site Name --}}
    <div>
      <label class="text-sm text-gray-400">Website Name</label>
      <input name="site_name" value="{{ old('site_name', $setting->site_name) }}" required
             class="mt-1 w-full bg-black border border-zinc-800 rounded-xl px-4 py-3 focus:border-yellow-400 outline-none">
    </div>

    {{-- Slogan --}}
    <div>
      <label class="text-sm text-gray-400">Slogan</label>
      <input name="slogan" value="{{ old('slogan', $setting->slogan) }}"
             placeholder="Find a Room. Start Your Journey."
             class="mt-1 w-full bg-black border border-zinc-800 rounded-xl px-4 py-3 focus:border-yellow-400 outline-none">
    </div>

    {{-- Save --}}
    <div class="flex flex-wrap gap-3">
      <button class="px-6 py-3 rounded-xl bg-yellow-400 text-black font-bold hover:bg-yellow-300 transition shadow-lg shadow-yellow-400/20">
        💾 Save Changes
      </button>
      <a href="{{ route('admin.dashboard') }}"
         class="px-6 py-3 rounded-xl border border-zinc-700 text-gray-300 hover:border-yellow-400 transition">
        Cancel
      </a>
    </div>
  </form>

  {{-- Tips --}}
  <div class="mt-8 rounded-2xl border border-yellow-400/30 bg-yellow-400/5 p-5 text-sm text-gray-300">
    <p class="font-semibold text-yellow-400 mb-2">💡 Tips</p>
    <ul class="list-disc list-inside space-y-1 text-gray-400">
      <li>Logo ត្រូវបានបង្ហាញនៅ Navbar, Footer និង Welcome Page។</li>
      <li>បើអ្នកលុប Logo ចោល (មិន upload ថ្មី) វានឹងប្រើអក្សរ "R" ជា Default។</li>
      <li>សូមប្រើរូបភាពរាងការ៉េ (1:1) ដើម្បីឱ្យមើលទៅស្អាតបំផុត។</li>
    </ul>
  </div>
</div>

<script>
  function previewLogo(input) {
    if (!input.files || !input.files[0]) return;
    const reader = new FileReader();
    reader.onload = (e) => {
      const img = document.getElementById('logoPreview');
      img.src = e.target.result;
      document.getElementById('logoPreviewWrap').classList.remove('hidden');
    };
    reader.readAsDataURL(input.files[0]);
  }
</script>
@endsection
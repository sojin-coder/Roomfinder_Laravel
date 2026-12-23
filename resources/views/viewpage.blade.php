@extends('layouts.app')
@section('title', 'Welcome — RoomFinder')

@section('content')

{{-- ================= HERO ================= --}}
<section class="relative overflow-hidden">
  {{-- Glow --}}
  <div class="pointer-events-none absolute -top-40 -left-40 w-[500px] h-[500px] bg-yellow-400/10 rounded-full blur-3xl"></div>
  <div class="pointer-events-none absolute -bottom-40 -right-40 w-[500px] h-[500px] bg-yellow-400/10 rounded-full blur-3xl"></div>

  {{-- Progress bar --}}
  <div class="fixed top-0 left-0 right-0 h-1 bg-zinc-900 z-50">
    <div id="progressBar" class="h-full bg-yellow-400 transition-all duration-1000" style="width:0%"></div>
  </div>

  <div class="relative max-w-6xl mx-auto px-4 md:px-6 py-14">

    {{-- ================= LOGO + NAME ================= --}}
    <div class="flex flex-col items-center text-center">
      <div class="w-20 h-20 rounded-2xl bg-yellow-400 text-black grid place-items-center font-black text-4xl
            shadow-lg shadow-yellow-400/30 overflow-hidden">
  @if($setting->logo_url)
    <img src="{{ $setting->logo_url }}" alt="Logo" class="w-full h-full object-cover">
  @else
    {{ strtoupper(substr($setting->site_name ?? 'R', 0, 1)) }}
  @endif
</div>
<h1 class="mt-5 text-4xl md:text-5xl font-extrabold tracking-tight">
  {{ $setting->site_name }}
</h1>
<p class="text-gray-400 mt-2 text-lg">{{ $setting->slogan }}</p>
      <p class="text-gray-400 mt-2 text-lg">Find a Room. Start Your Journey.</p>

      <span class="mt-4 inline-flex items-center gap-2 px-3 py-1 rounded-full bg-yellow-400/10 border border-yellow-400/30 text-yellow-400 text-xs font-semibold">
        🏠 #1 Room Finder for Students in Cambodia
      </span>
    </div>

    {{-- ================= ABOUT ================= --}}
    <div class="mt-10 rounded-2xl border border-zinc-800 bg-zinc-900/60 backdrop-blur p-6 md:p-8">
      <h2 class="text-2xl font-bold text-yellow-400 mb-3">អំពីគេហទំព័រនេះ</h2>
      <p class="text-gray-300 leading-relaxed">
        <b class="text-white">RoomFinder</b> គឺជាប្រព័ន្ធស្វែងរកបន្ទប់ជួល
        សម្រាប់និស្សិត និងអ្នកដែលកំពុងស្វែងរកបន្ទប់នៅជិតសាលារៀន
        ឬតាមតំបន់ដែលអ្នកចង់បាន។ អ្នកអាចស្វែងរកតាមឈ្មោះ តម្លៃ
        ទីតាំង និងមើលលើផែនទីបានយ៉ាងងាយស្រួល។
      </p>
      <p class="text-gray-400 text-sm mt-3">
        គេហទំព័រនេះត្រូវបានបង្កើតឡើងដើម្បីជួយសម្រួលដល់ការស្វែងរក
        និងការផ្សាយបន្ទប់ជួលឱ្យកាន់តែមានប្រសិទ្ធភាព។
      </p>
    </div>

    {{-- ================= FEATURES / WHAT WE HELP ================= --}}
    <div class="mt-10">
      <h2 class="text-2xl font-bold text-center mb-6">
        អ្វីដែលយើង <span class="text-yellow-400">ជួយអ្នកបាន</span>
      </h2>

      <div class="grid md:grid-cols-3 gap-4">
        <div class="rounded-2xl border border-zinc-800 bg-zinc-900/60 p-5">
          <div class="w-12 h-12 rounded-xl bg-yellow-400/10 border border-yellow-400/30 grid place-items-center text-2xl mb-3">🔍</div>
          <h3 class="font-bold text-white">ស្វែងរកងាយស្រួល</h3>
          <p class="text-sm text-gray-400 mt-1">
            ស្វែងរកតាមឈ្មោះ តំបន់ តម្លៃ ឬសាលារៀន ក្នុងរយៈពេលប៉ុន្មានវិនាទី។
          </p>
        </div>

        <div class="rounded-2xl border border-zinc-800 bg-zinc-900/60 p-5">
          <div class="w-12 h-12 rounded-xl bg-yellow-400/10 border border-yellow-400/30 grid place-items-center text-2xl mb-3">🗺️</div>
          <h3 class="font-bold text-white">មើលលើផែនទី</h3>
          <p class="text-sm text-gray-400 mt-1">
            មើលទីតាំងបន្ទប់ពិតប្រាកដលើផែនទី និងចម្ងាយពីសាលារៀន។
          </p>
        </div>

        <div class="rounded-2xl border border-zinc-800 bg-zinc-900/60 p-5">
          <div class="w-12 h-12 rounded-xl bg-yellow-400/10 border border-yellow-400/30 grid place-items-center text-2xl mb-3">📶</div>
          <h3 class="font-bold text-white">ព័ត៌មានលម្អិត</h3>
          <p class="text-sm text-gray-400 mt-1">
            ដឹងពីតម្លៃទឹក ភ្លើង ទំហំបន្ទប់ Wi-Fi និងចំណតរថយន្ត មុនពេលទាក់ទង។
          </p>
        </div>

        <div class="rounded-2xl border border-zinc-800 bg-zinc-900/60 p-5">
          <div class="w-12 h-12 rounded-xl bg-yellow-400/10 border border-yellow-400/30 grid place-items-center text-2xl mb-3">♥</div>
          <h3 class="font-bold text-white">រក្សាទុកបន្ទប់</h3>
          <p class="text-sm text-gray-400 mt-1">
            ចុច Favorite ដើម្បីរក្សាទុកបន្ទប់ដែលអ្នកចូលចិត្ត មើលពេលក្រោយបាន។
          </p>
        </div>

        <div class="rounded-2xl border border-zinc-800 bg-zinc-900/60 p-5">
          <div class="w-12 h-12 rounded-xl bg-yellow-400/10 border border-yellow-400/30 grid place-items-center text-2xl mb-3">🏫</div>
          <h3 class="font-bold text-white">ជិតសាលារៀន</h3>
          <p class="text-sm text-gray-400 mt-1">
            ជ្រើសសាលារៀនរបស់អ្នក ហើយមើលបន្ទប់នៅជិតបំផុតជាមួយចម្ងាយគណនា។
          </p>
        </div>

        <div class="rounded-2xl border border-zinc-800 bg-zinc-900/60 p-5">
          <div class="w-12 h-12 rounded-xl bg-yellow-400/10 border border-yellow-400/30 grid place-items-center text-2xl mb-3">📞</div>
          <h3 class="font-bold text-white">ទាក់ទងម្ចាស់ផ្ទះ</h3>
          <p class="text-sm text-gray-400 mt-1">
            មើលលេខទូរស័ព្ទ និង Telegram របស់ម្ចាស់បន្ទប់ដោយផ្ទាល់។
          </p>
        </div>
      </div>
    </div>

    {{-- ================= HOW TO USE ================= --}}
    <div class="mt-12">
      <h2 class="text-2xl font-bold text-center mb-6">
        របៀប <span class="text-yellow-400">ប្រើប្រាស់</span>
      </h2>

      <div class="grid md:grid-cols-2 gap-6">

        {{-- For Students --}}
        <div class="rounded-2xl border border-zinc-800 bg-zinc-900/60 p-6">
          <h3 class="font-bold text-yellow-400 mb-4 flex items-center gap-2">
            🎓 សម្រាប់និស្សិត (Student)
          </h3>
          <ol class="space-y-3 text-sm text-gray-300">
            <li class="flex gap-3">
              <span class="w-6 h-6 rounded-full bg-yellow-400 text-black grid place-items-center font-bold text-xs shrink-0">1</span>
              <span>បង្កើតគណនីជា <b>Student</b> ហើយចូល Login។</span>
            </li>
            <li class="flex gap-3">
              <span class="w-6 h-6 rounded-full bg-yellow-400 text-black grid place-items-center font-bold text-xs shrink-0">2</span>
              <span>ស្វែងរកបន្ទប់តាមតំបន់ តម្លៃ ឬសាលារៀន ហើយមើលលើផែនទី។</span>
            </li>
            <li class="flex gap-3">
              <span class="w-6 h-6 rounded-full bg-yellow-400 text-black grid place-items-center font-bold text-xs shrink-0">3</span>
              <span>ចុច <b>Favorite</b> ដើម្បីរក្សាទុក ហើយទាក់ទងម្ចាស់បន្ទប់តាម Phone ឬ Telegram។</span>
            </li>
          </ol>
        </div>

        {{-- For Owners --}}
        <div class="rounded-2xl border border-zinc-800 bg-zinc-900/60 p-6">
          <h3 class="font-bold text-yellow-400 mb-4 flex items-center gap-2">
            🏠 សម្រាប់ម្ចាស់បន្ទប់ (Owner)
          </h3>
          <ol class="space-y-3 text-sm text-gray-300">
            <li class="flex gap-3">
              <span class="w-6 h-6 rounded-full bg-yellow-400 text-black grid place-items-center font-bold text-xs shrink-0">1</span>
              <span>បង្កើតគណនីជា <b>Owner</b> ហើយចូល Login។</span>
            </li>
            <li class="flex gap-3">
              <span class="w-6 h-6 rounded-full bg-yellow-400 text-black grid place-items-center font-bold text-xs shrink-0">2</span>
              <span>បង្កើតបន្ទប់ថ្មីដោយបញ្ចូលព័ត៌មាន តម្លៃ ទីតាំង និងរូបភាព។</span>
            </li>
            <li class="flex gap-3">
              <span class="w-6 h-6 rounded-full bg-yellow-400 text-black grid place-items-center font-bold text-xs shrink-0">3</span>
              <span>រង់ចាំ Admin អនុម័ត រួចបន្ទប់នឹងបង្ហាញលើ Website។</span>
            </li>
          </ol>
        </div>
      </div>
    </div>

    {{-- ================= DEVELOPER ================= --}}
    <div class="mt-12 rounded-2xl border border-yellow-400/30 bg-yellow-400/5 p-6 md:p-8 text-center">
      <div class="w-16 h-16 mx-auto rounded-2xl bg-yellow-400 text-black grid place-items-center font-black text-2xl">
        SP
      </div>
      <h3 class="mt-4 font-bold text-yellow-400 text-lg">👨‍💻 អ្នកបង្កើត / Developer</h3>
      <p class="text-white font-bold text-xl mt-1">Sojn Prak (Ren)</p>
      <p class="text-gray-400 text-sm">Full-stack Developer (Laravel + React)</p>
      <p class="text-gray-500 text-sm">ETEC — Computer Science</p>

      <div class="mt-4 flex flex-wrap justify-center gap-3 text-sm">
        <a href="tel:+85512345678" class="px-4 py-2 rounded-lg bg-black border border-zinc-800 hover:border-yellow-400 transition">
          📞 +855 12 345 678
        </a>
        <a href="https://t.me/yourusername" target="_blank"
           class="px-4 py-2 rounded-lg bg-black border border-zinc-800 hover:border-yellow-400 transition">
          ✈ @yourusername
        </a>
        <a href="mailto:admin@roomfinder.com"
           class="px-4 py-2 rounded-lg bg-black border border-zinc-800 hover:border-yellow-400 transition">
          ✉ admin@roomfinder.com
        </a>
      </div>
    </div>

    {{-- ================= CTA ================= --}}
    <div class="mt-10 flex flex-col sm:flex-row items-center justify-between gap-4">
      <p class="text-sm text-gray-500">
        នឹងបន្តទៅទំព័រដើមក្នុងរយៈពេល
        <span id="countdown" class="text-yellow-400 font-bold">60</span>s...
      </p>
      <button onclick="skipWelcome()"
              class="px-6 py-3 rounded-xl bg-yellow-400 text-black font-bold hover:bg-yellow-300 active:scale-95 transition shadow-lg shadow-yellow-400/20">
        បន្តទៅទំព័រដើម →
      </button>
    </div>
  </div>
</section>

<script>
  // Countdown
  let s = 60;
  const countEl = document.getElementById('countdown');
  const progressBar = document.getElementById('progressBar');
  const homeUrl = "{{ route('home') }}";

  const timer = setInterval(() => {
    s--;
    if (countEl) countEl.textContent = s;
    if (progressBar) progressBar.style.width = ((60 - s) / 60 * 100) + '%';

    if (s <= 0) {
      clearInterval(timer);
      window.location.href = homeUrl;
    }
  }, 1000);

  function skipWelcome() {
    clearInterval(timer);
    window.location.href = homeUrl;
  }
</script>

@endsection
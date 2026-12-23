@extends('layouts.app')
@section('title', 'Welcome - RoomFinder')

@section('content')
<div class="relative min-h-screen flex items-center justify-center px-6 py-16">
  <div class="w-full max-w-3xl">
    <div class="flex flex-col items-center text-center">
      <div class="w-16 h-16 rounded-2xl bg-yellow-400 text-black grid place-items-center font-black text-3xl shadow-lg shadow-yellow-400/30">R</div>
      <h1 class="mt-5 text-4xl md:text-5xl font-extrabold">Room<span class="text-yellow-400">Finder</span></h1>
      <p class="text-gray-400 mt-2">Find a Room. Start Your Journey.</p>
    </div>

    <div class="mt-10 rounded-2xl border border-zinc-800 bg-zinc-900/60 p-6 md:p-8">
      <h2 class="text-2xl font-bold text-yellow-400 mb-3">អំពីគេហទំព័រនេះ</h2>
      <p class="text-gray-300 leading-relaxed">
        <b class="text-white">RoomFinder</b> គឺជាប្រព័ន្ធស្វែងរកបន្ទប់ជួលសម្រាប់និស្សិត
        និងអ្នកដែលកំពុងស្វែងរកបន្ទប់នៅជិតសាលារៀន។ អ្នកអាចស្វែងរកតាមឈ្មោះ តម្លៃ
        ទីតាំង និងមើលលើផែនទីបានយ៉ាងងាយស្រួល។
      </p>
    </div>

    <div class="mt-6 grid md:grid-cols-2 gap-4">
      <div class="rounded-2xl border border-zinc-800 bg-zinc-900/60 p-5">
        <h3 class="font-bold text-yellow-400 mb-2">👨‍💻 Developer</h3>
        <p class="text-gray-300"><b>Sojn Prak (Ren)</b></p>
        <p class="text-gray-500 text-sm">Full-stack Developer (Laravel)</p>
        <p class="text-gray-500 text-sm mt-1">ETEC — Computer Science</p>
      </div>

      <div class="rounded-2xl border border-zinc-800 bg-zinc-900/60 p-5">
        <h3 class="font-bold text-yellow-400 mb-2">📬 ព័ត៌មានទាក់ទង</h3>
        <ul class="space-y-2 text-sm text-gray-300">
          <li>📞 Phone: <a href="tel:+85512345678" class="text-yellow-400 hover:underline">+855 12 345 678</a></li>
          <li>✈ Telegram: <a href="https://t.me/yourusername" class="text-yellow-400 hover:underline">@yourusername</a></li>
          <li>✉ Email: <a href="mailto:admin@roomfinder.com" class="text-yellow-400 hover:underline">admin@roomfinder.com</a></li>
          <li>🌐 Facebook: <a href="https://facebook.com/yourpage" class="text-yellow-400 hover:underline">RoomFinder KH</a></li>
        </ul>
      </div>
    </div>

    <div class="mt-8 flex flex-col sm:flex-row items-center justify-between gap-4">
      <p class="text-sm text-gray-500">នឹងបន្តទៅទំព័រដើមក្នុងរយៈពេល <span id="countdown" class="text-yellow-400 font-bold">60</span>s...</p>
      <a href="{{ route('home') }}" class="px-6 py-3 rounded-xl bg-yellow-400 text-black font-bold hover:bg-yellow-300">
        បន្តទៅទំព័រដើម →
      </a>
    </div>
  </div>
</div>

<script>
  let s = 60;
  const el = document.getElementById('countdown');
  const timer = setInterval(() => {
    s--;
    el.textContent = s;
    if (s <= 0) {
      clearInterval(timer);
      window.location.href = "{{ route('home') }}";
    }
  }, 1000);
</script>
@endsection
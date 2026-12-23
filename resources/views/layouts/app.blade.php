<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- SEO --}}
    <title>@yield('title', 'RoomFinder — Find Your Perfect Room')</title>
    <meta name="description" content="RoomFinder — Find rooms near your school. Search by area, price, Wi-Fi, parking and more.">
    <meta property="og:title" content="@yield('title', 'RoomFinder')">
    <meta property="og:description" content="Find a Room. Start Your Journey.">
    <meta property="og:type" content="website">

    {{-- Khmer Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Tailwind CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: { brand: '#facc15' },
            fontFamily: {
              sans: ['Inter', 'Kantumruy Pro', 'sans-serif'],
              khmer: ['Kantumruy Pro', 'sans-serif'],
            }
          }
        }
      }
    </script>

    {{-- Leaflet --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    {{-- AOS Animation (for About page) --}}
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <style>
      html { scroll-behavior: smooth; }
      body { font-family: 'Inter', 'Kantumruy Pro', sans-serif; }

      /* Dark map */
      .dark-map .leaflet-tile-pane {
        filter: invert(100%) hue-rotate(180deg) brightness(95%) contrast(90%);
      }
      .leaflet-container { background:#000 !important; }
      .leaflet-popup-content-wrapper { background:#18181b; color:#fafafa; border-radius:.75rem; }
      .leaflet-popup-tip { background:#18181b; }

      /* Yellow scrollbar */
      ::-webkit-scrollbar { width: 8px; height: 8px; }
      ::-webkit-scrollbar-track { background: #09090b; }
      ::-webkit-scrollbar-thumb { background: #facc15; border-radius: 9999px; }
      ::-webkit-scrollbar-thumb:hover { background: #eab308; }

      /* Flash auto-hide */
      .flash { animation: fadeOut 0.5s ease 3.5s forwards; }
      @keyframes fadeOut { to { opacity: 0; visibility: hidden; transform: translateY(-8px); } }

      /* Navbar active underline */
      .nav-link { position: relative; }
      .nav-link.active::after {
        content: '';
        position: absolute;
        left: 0; right: 0; bottom: -6px;
        height: 2px;
        background: #facc15;
        border-radius: 9999px;
      }
    </style>
</head>

<body class="bg-black text-white min-h-screen flex flex-col">

{{-- ================= NAVBAR ================= --}}
<nav class="sticky top-0 z-50 bg-black/80 backdrop-blur-lg border-b border-yellow-500/20">
  <div class="max-w-7xl mx-auto px-4 md:px-6 h-16 flex items-center justify-between">

    {{-- Logo --}}
   <a href="{{ route('home') }}" class="flex items-center gap-2 group">
  @if($setting->logo_url)
    <img src="{{ $setting->logo_url }}" alt="Logo"
         class="w-9 h-9 rounded-xl object-cover group-hover:rotate-6 transition-transform">
  @else
    <span class="w-9 h-9 rounded-xl bg-yellow-400 text-black grid place-items-center font-black text-lg
                 group-hover:rotate-6 transition-transform">
      {{ strtoupper(substr($setting->site_name ?? 'R', 0, 1)) }}
    </span>
  @endif
  <div class="leading-none">
    <p class="font-extrabold text-lg">{{ $setting->site_name }}</p>
    <p class="text-[10px] text-gray-500 tracking-wide">{{ $setting->slogan }}</p>
  </div>
</a>

    {{-- Desktop links --}}
    <div class="hidden md:flex items-center gap-6 text-sm font-medium">
      <a href="{{ route('home') }}"
         class="nav-link hover:text-yellow-400 transition {{ request()->routeIs('home') ? 'active text-yellow-400' : '' }}">
        HOME
      </a>

      {{-- ABOUT --}}
      <a href="{{ route('info') }}"
         class="nav-link hover:text-yellow-400 transition {{ request()->routeIs('info') ? 'active text-yellow-400' : '' }}">
        ABOUT
      </a>

      @auth
        @if(auth()->user()->role === 'owner')
          <a href="{{ route('owner.dashboard') }}"
             class="nav-link hover:text-yellow-400 transition {{ request()->routeIs('owner.*') ? 'active text-yellow-400' : '' }}">
            MY ROOMS
          </a>
        @endif
        @if(auth()->user()->role === 'admin')
          <a href="{{ route('admin.dashboard') }}"
             class="nav-link hover:text-yellow-400 transition {{ request()->routeIs('admin.*') ? 'active text-yellow-400' : '' }}">
            ADMIN
          </a>
        @endif
        <a href="{{ route('favorites') }}"
           class="nav-link hover:text-yellow-400 transition {{ request()->routeIs('favorites') ? 'active text-yellow-400' : '' }}">
          ♥ FAVORITES
        </a>
      @endauth
    </div>

    {{-- Right actions --}}
    <div class="hidden md:flex items-center gap-3 text-sm">
      @auth
        <span class="text-gray-400">{{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button class="px-4 py-1.5 rounded-lg bg-yellow-400 text-black font-semibold hover:bg-yellow-300 active:scale-95 transition">
            Logout
          </button>
        </form>
      @else
        <a href="{{ route('login') }}" class="hover:text-yellow-400 transition">Login</a>
        <a href="{{ route('register') }}"
           class="px-4 py-1.5 rounded-lg bg-yellow-400 text-black font-semibold hover:bg-yellow-300 active:scale-95 transition">
          Register
        </a>
      @endauth
    </div>

    {{-- Mobile hamburger --}}
    <button id="mobileMenuBtn" class="md:hidden w-10 h-10 rounded-lg bg-zinc-900 border border-zinc-800 grid place-items-center">
      ☰
    </button>
  </div>

  {{-- Mobile menu --}}
  <div id="mobileMenu" class="md:hidden hidden border-t border-zinc-800 bg-black/95 px-6 py-4 space-y-3 text-sm">
    <a href="{{ route('home') }}" class="block hover:text-yellow-400">🏠 Home</a>

    {{-- ABOUT --}}
    <a href="{{ route('info') }}" class="block hover:text-yellow-400">ℹ️ About</a>

    @auth
      @if(auth()->user()->role === 'owner')
        <a href="{{ route('owner.dashboard') }}" class="block hover:text-yellow-400">🏘️ My Rooms</a>
      @endif
      @if(auth()->user()->role === 'admin')
        <a href="{{ route('admin.dashboard') }}" class="block hover:text-yellow-400">⚙️ Admin</a>
      @endif
      <a href="{{ route('favorites') }}" class="block hover:text-yellow-400">♥ Favorites</a>

      <div class="pt-3 border-t border-zinc-800">
        <p class="text-gray-400 text-xs mb-2">Signed in as <b class="text-yellow-400">{{ auth()->user()->name }}</b></p>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button class="w-full px-4 py-2 rounded-lg bg-yellow-400 text-black font-semibold">Logout</button>
        </form>
      </div>
    @else
      <a href="{{ route('login') }}" class="block hover:text-yellow-400">🔑 Login</a>
      <a href="{{ route('register') }}" class="block px-4 py-2 rounded-lg bg-yellow-400 text-black font-semibold text-center">
        Register
      </a>
    @endauth
  </div>
</nav>

{{-- ================= FLASH MESSAGES ================= --}}
@if(session('success'))
  <div class="flash max-w-7xl mx-auto px-4 md:px-6 pt-4">
    <div class="rounded-xl border border-green-500/40 bg-green-500/10 px-4 py-3 text-green-400 flex items-center gap-2">
      <span>✅</span> {{ session('success') }}
    </div>
  </div>
@endif

@if($errors->any())
  <div class="flash max-w-7xl mx-auto px-4 md:px-6 pt-4">
    <div class="rounded-xl border border-red-500/40 bg-red-500/10 px-4 py-3 text-red-400 flex items-center gap-2">
      <span>⚠️</span> {{ $errors->first() }}
    </div>
  </div>
@endif

{{-- ================= MAIN CONTENT ================= --}}
<main class="flex-1">
  @yield('content')
</main>

{{-- ================= FOOTER ================= --}}
<footer class="border-t border-zinc-800 bg-zinc-950 mt-16">
  <div class="max-w-7xl mx-auto px-4 md:px-6 py-10 grid md:grid-cols-4 gap-8">

    {{-- Brand --}}
    <div>
      <a href="{{ route('home') }}" class="flex items-center gap-2">
  @if($setting->logo_url)
    <img src="{{ $setting->logo_url }}" alt="Logo" class="w-8 h-8 rounded-lg object-cover">
  @else
    <span class="w-8 h-8 rounded-lg bg-yellow-400 text-black grid place-items-center font-black">
      {{ strtoupper(substr($setting->site_name ?? 'R', 0, 1)) }}
    </span>
  @endif
  <span class="font-extrabold text-lg">{{ $setting->site_name }}</span>
</a>
      <p class="text-gray-400 text-sm mt-3 leading-relaxed">
        Find a Room. Start Your Journey. <br>
        The easiest way to find a place near your school.
      </p>
    </div>

    {{-- Links --}}
    <div>
      <h4 class="font-bold text-yellow-400 mb-3">Quick Links</h4>
      <ul class="space-y-2 text-sm text-gray-400">
        <li><a href="{{ route('home') }}" class="hover:text-yellow-400">Home</a></li>
        <li><a href="{{ route('info') }}" class="hover:text-yellow-400">About Us</a></li>
        <li><a href="{{ route('login') }}" class="hover:text-yellow-400">Login</a></li>
        <li><a href="{{ route('register') }}" class="hover:text-yellow-400">Register</a></li>
      </ul>
    </div>

    {{-- Contact --}}
    <div>
      <h4 class="font-bold text-yellow-400 mb-3">Contact</h4>
      <ul class="space-y-2 text-sm text-gray-400">
        <li>📞 <a href="tel:+85512345678" class="hover:text-yellow-400">+855 12 345 678</a></li>
        <li>✈ <a href="https://t.me/yourusername" class="hover:text-yellow-400">@yourusername</a></li>
        <li>✉ <a href="mailto:admin@roomfinder.com" class="hover:text-yellow-400">admin@roomfinder.com</a></li>
      </ul>
    </div>

    {{-- Developer --}}
    <div>
      <h4 class="font-bold text-yellow-400 mb-3">Developer</h4>
      <p class="text-sm text-gray-300"><b>Sojn Prak (Ren)</b></p>
      <p class="text-xs text-gray-500">Full-stack Developer</p>
      <p class="text-xs text-gray-500">ETEC — Computer Science</p>
    </div>
  </div>

  <div class="border-t border-zinc-800">
    <div class="max-w-7xl mx-auto px-4 md:px-6 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-gray-500">
      <p>© {{ date('Y') }} RoomFinder. All rights reserved.</p>
      <p>Made with ❤️ in Cambodia</p>
    </div>
  </div>
</footer>

{{-- ================= BACK TO TOP ================= --}}
<button id="backToTop"
        class="fixed bottom-6 left-6 z-40 w-11 h-11 rounded-full bg-yellow-400 text-black font-bold
               shadow-lg shadow-yellow-400/30 opacity-0 pointer-events-none transition-all">
  ↑
</button>

{{-- ================= SCRIPTS ================= --}}
<script>
  // Mobile menu toggle
  document.getElementById('mobileMenuBtn')?.addEventListener('click', () => {
    document.getElementById('mobileMenu')?.classList.toggle('hidden');
  });

  // Back to top
  const backToTop = document.getElementById('backToTop');
  window.addEventListener('scroll', () => {
    if (window.scrollY > 400) {
      backToTop.classList.remove('opacity-0', 'pointer-events-none');
    } else {
      backToTop.classList.add('opacity-0', 'pointer-events-none');
    }
  });
  backToTop?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

  // Init AOS (if available)
  if (window.AOS) {
    AOS.init({ duration: 1000, once: true, offset: 100, easing: 'ease-in-out' });
  }
</script>

</body>
</html>
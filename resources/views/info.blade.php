@extends('layouts.app')
@section('title', 'About Us — RoomFinder')

@section('content')

{{-- ================= HERO SECTION ================= --}}
<section class="relative w-full h-[500px] md:h-[650px] flex items-center justify-center overflow-hidden"
         data-aos="fade-down" data-aos-duration="1500"
         style="background-image: url('https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?q=80&w=1600&auto=format&fit=crop');
                background-size: cover; background-position: center;">
  <div class="absolute inset-0 bg-black/60 z-0"></div>
  <div class="relative z-10 text-center px-6 max-w-4xl">
    <h1 data-aos="fade-up" data-aos-delay="200"
        class="text-white text-5xl md:text-7xl font-extrabold tracking-tight mb-6">
      Our <span class="text-yellow-400">Story</span>
    </h1>
    <p data-aos="fade-up" data-aos-delay="400"
       class="text-gray-200 text-lg md:text-2xl italic font-light mb-10 leading-relaxed">
      "Find a Room. Start Your Journey — Helping students find their perfect home since 2024."
    </p>
    <a href="{{ route('home') }}"
       data-aos="zoom-in" data-aos-delay="600"
       class="inline-block px-10 py-4 bg-yellow-400 text-black rounded-full font-bold text-lg
              hover:bg-yellow-300 transition-all transform hover:scale-105 shadow-2xl shadow-yellow-400/30">
      Explore Rooms
    </a>
  </div>
</section>

{{-- ================= ABOUT SECTION ================= --}}
<section class="py-20 bg-black">
  <div class="max-w-6xl mx-auto px-6 flex flex-col md:flex-row items-center gap-16">

    {{-- Content Left --}}
    <div class="flex-1 text-left" data-aos="fade-right" data-aos-duration="1200">
      <h2 class="text-4xl md:text-5xl font-extrabold text-yellow-400 mb-8">
        Helping Students <br /> Since 2024
      </h2>
      <div class="text-gray-300 space-y-6 text-lg leading-relaxed">
        <p data-aos="fade-up" data-aos-delay="200">
          Founded in the heart of Phnom Penh, <b class="text-white">RoomFinder</b> began as a simple
          project to help students find safe, affordable, and convenient rooms near their school.
        </p>
        <p data-aos="fade-up" data-aos-delay="400">
          What started as a small classroom project has grown into a full-featured
          platform where students can search, filter, view on map, and contact owners directly.
        </p>
        <p data-aos="fade-up" data-aos-delay="600">
          Today, we're more than just a website — we're a community hub connecting
          students with trusted room owners across Cambodia.
        </p>
      </div>
      <a href="#team"
         data-aos="fade-up" data-aos-delay="800"
         class="inline-block mt-10 px-10 py-4 border-2 border-yellow-400 text-yellow-400 rounded-full font-bold
                hover:bg-yellow-400 hover:text-black transition-all duration-300">
        Meet Our Team
      </a>
    </div>

    {{-- Image Right --}}
    <div class="flex-1 relative" data-aos="fade-left" data-aos-duration="1200">
      <div class="absolute -inset-4 bg-yellow-400/10 rounded-[3rem] -z-10 transform rotate-3"></div>
      <img src="https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?q=80&w=1000&auto=format&fit=crop"
           class="rounded-[2.5rem] w-full h-[500px] object-cover shadow-2xl border border-zinc-800
                  transition-transform duration-700 hover:rotate-0"
           alt="RoomFinder">
    </div>
  </div>
</section>

{{-- ================= TEAM SECTION ================= --}}
<section id="team" class="py-24 bg-zinc-950">
  <div class="max-w-7xl mx-auto px-6 text-center">
    <h2 data-aos="fade-up" class="text-4xl md:text-5xl font-extrabold text-white mb-6">
      Meet Our <span class="text-yellow-400">Team</span>
    </h2>
    <p data-aos="fade-up" data-aos-delay="200"
       class="text-gray-400 max-w-2xl mx-auto mb-20 text-lg">
      Our passionate team is dedicated to creating exceptional experiences for every student.
    </p>

    {{-- Teacher Card --}}
    <div data-aos="flip-left" data-aos-duration="1200"
         class="w-full max-w-[500px] mx-auto mb-10 bg-zinc-900 p-10 rounded-[3rem]
                border border-zinc-800 shadow-[0_20px_50px_rgba(0,0,0,0.5)]
                hover:shadow-2xl hover:shadow-yellow-400/10 hover:-translate-y-2 transition-all duration-500 group">
      <div class="relative w-48 h-48 mx-auto mb-8">
        <div class="absolute inset-0 bg-yellow-400/20 rounded-full scale-0 group-hover:scale-105 transition-transform duration-500"></div>
        <div class="w-full h-full bg-zinc-800 rounded-full overflow-hidden ring-8 ring-zinc-900 relative z-10">
          <img src="https://ui-avatars.com/api/?name=Loem+Meyching&background=facc15&color=000&size=400"
               alt="Teacher"
               class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700 scale-110 group-hover:scale-100">
        </div>
      </div>

      <h3 class="text-3xl font-bold text-white mb-2 italic">Teacher</h3>

      <span class="inline-block bg-yellow-400/20 text-yellow-400 text-xs font-bold px-4 py-1 rounded-full mb-4">
        Instructor
      </span>

      <p class="text-yellow-400 font-black text-xs uppercase tracking-[0.3em] mb-6">
        Web Development Teacher
      </p>

      <p class="text-gray-400 text-base leading-relaxed mb-10">
        Passionate instructor with strong experience in Web Development,
        dedicated to helping students build real-world projects and succeed in tech careers.
      </p>

      <div class="flex justify-center gap-5">
        <a href="#" class="w-12 h-12 flex items-center justify-center rounded-full bg-zinc-800 text-gray-400 hover:bg-yellow-400 hover:text-black hover:rotate-[360deg] transition-all duration-500">f</a>
        <a href="#" class="w-12 h-12 flex items-center justify-center rounded-full bg-zinc-800 text-gray-400 hover:bg-yellow-400 hover:text-black hover:rotate-[360deg] transition-all duration-500">in</a>
        <a href="#" class="w-12 h-12 flex items-center justify-center rounded-full bg-zinc-800 text-gray-400 hover:bg-yellow-400 hover:text-black hover:rotate-[360deg] transition-all duration-500">ig</a>
      </div>
    </div>

    {{-- Team Members Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-10 mt-12">
     
@php
    $teamMembers = [
        [
            'name' => 'Loem Meyching',
            'role' => 'UI/UX Designer',
            'desc' => 'Responsible for designing user interfaces and user experiences, creating modern, attractive, and user-friendly designs for the RoomFinder platform.',
            'image' => asset('images/team/meyching.jpg'),
        ],
        [
            'name' => 'Lach Sophoeus',
            'role' => 'Presenter & Team Communication',
            'desc' => 'Responsible for presenting the RoomFinder project, explaining its features, communicating project ideas, and demonstrating the system to audiences.',
            'image' => asset('images/team/sophoeus.jpg'),
        ],
        [
            'name' => 'Khut Raksa',
            'role' => 'Backend Developer',
            'desc' => 'Responsible for backend development using Laravel and MySQL, designing database structures, developing RESTful APIs, implementing system logic, and managing data security.',
            'image' => asset('images/team/raksa.jpg'),
        ],
    ];
@endphp


      @foreach($teamMembers as $index => $member)
        <div data-aos="fade-up" data-aos-delay="{{ $index * 150 }}"
             class="bg-zinc-900 p-10 rounded-[3rem] border border-zinc-800
                    shadow-[0_20px_50px_rgba(0,0,0,0.5)]
                    hover:shadow-2xl hover:shadow-yellow-400/10 hover:-translate-y-2 transition-all duration-500 group">
          <div class="relative w-40 h-40 mx-auto mb-8">
            <div class="absolute inset-0 bg-yellow-400/20 rounded-full scale-0 group-hover:scale-105 transition-transform duration-500"></div>
            <div class="w-full h-full bg-zinc-800 rounded-full overflow-hidden ring-8 ring-zinc-900 relative z-10">
              <img src="{{ $member['image'] }}" alt="{{ $member['name'] }}"
                   class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700 scale-110 group-hover:scale-100">
            </div>
          </div>

          <h3 class="text-2xl font-bold text-white mb-2 italic">{{ $member['name'] }}</h3>
          <p class="text-yellow-400 font-black text-xs uppercase tracking-[0.25em] mb-4">
            {{ $member['role'] }}
          </p>
          <p class="text-gray-400 text-sm leading-relaxed mb-8">
            {{ $member['desc'] }}
          </p>

          <div class="flex justify-center gap-4">
            <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-zinc-800 text-gray-400 hover:bg-yellow-400 hover:text-black hover:rotate-[360deg] transition-all duration-500">f</a>
            <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-zinc-800 text-gray-400 hover:bg-yellow-400 hover:text-black hover:rotate-[360deg] transition-all duration-500">in</a>
            <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-zinc-800 text-gray-400 hover:bg-yellow-400 hover:text-black hover:rotate-[360deg] transition-all duration-500">ig</a>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

{{-- ================= AOS SCRIPT ================= --}}
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({
    duration: 1000,
    once: true,
    offset: 100,
    easing: 'ease-in-out',
  });
</script>

@endsection
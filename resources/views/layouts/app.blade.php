<!doctype html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#1f1238">
  <title>@yield('title', 'Buku Tamu') · {{ config('app.name') }}</title>
  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700|sora:500,600,700&display=swap" rel="stylesheet">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

@auth
@php
  $nav = [
    ['admin.dashboard', 'Dashboard', 'admin.dashboard', 'dashboard'],
    ['admin.kunjungan.index', 'Data Kunjungan', 'admin.kunjungan.*', 'clipboard'],
    ['admin.qr', 'QR Code', 'admin.qr', 'qr'],
  ];
  if (auth()->user()->role === 'admin') {
    $nav[] = ['admin.staff.index', 'Guru / Staf', 'admin.staff.*', 'users'];
  }
@endphp

<div id="navScrim" class="app-scrim fixed inset-0 z-40 bg-plum-950/60 backdrop-blur-sm print:hidden"></div>

<aside id="sidebar" class="app-aside panel-plum fixed inset-y-0 left-0 z-50 flex w-64 flex-col print:hidden">
  <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-5 py-6 text-white">
    <span class="silver-sheen flex size-10 shrink-0 items-center justify-center rounded-xl text-plum-900 shadow-lg shadow-black/30">
      <x-icon name="book" :stroke="2"/>
    </span>
    <span class="min-w-0 leading-tight">
      <span class="block font-display text-[15px] font-semibold">Buku Tamu</span>
      <span class="block truncate text-xs text-silver-400">{{ config('app.name') }}</span>
    </span>
  </a>

  <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-2" aria-label="Menu utama">
    @foreach($nav as [$r, $label, $pattern, $icon])
      @php $active = request()->routeIs($pattern); @endphp
      <a href="{{ route($r) }}" @if($active) aria-current="page" @endif @class([
        'relative flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition',
        'bg-white/10 text-white' => $active,
        'text-silver-300 hover:bg-white/5 hover:text-white' => ! $active,
      ])>
        @if($active)<span class="absolute inset-y-2 left-0 w-[3px] rounded-r-full bg-brand-300"></span>@endif
        <x-icon :name="$icon" size="size-[18px]" :class="$active ? 'text-brand-300' : 'text-silver-400'"/>
        {{ $label }}
      </a>
    @endforeach
  </nav>

  <form method="post" action="{{ route('logout') }}" class="flex items-center gap-3 border-t border-white/10 p-4">@csrf
    <span class="silver-sheen flex size-9 shrink-0 items-center justify-center rounded-full text-sm font-bold text-plum-900">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
    <div class="min-w-0 flex-1 leading-tight">
      <div class="truncate text-sm font-semibold text-white">{{ auth()->user()->name }}</div>
      <div class="text-xs capitalize text-silver-400">{{ auth()->user()->role }}</div>
    </div>
    <button class="rounded-lg p-2 text-silver-300 transition hover:bg-white/10 hover:text-white" title="Keluar" aria-label="Keluar">
      <x-icon name="logout" size="size-[18px]"/>
    </button>
  </form>
</aside>

<div class="min-h-screen lg:pl-64 print:pl-0">
  <header class="sticky top-0 z-30 flex h-14 items-center gap-3 border-b border-silver-200 bg-white/85 px-4 backdrop-blur-xl lg:hidden print:hidden">
    <button id="navBtn" type="button" class="-ml-2 rounded-lg p-2 text-silver-700 transition hover:bg-silver-100" aria-label="Buka menu" aria-controls="sidebar" aria-expanded="false">
      <x-icon name="menu"/>
    </button>
    <span class="font-display text-[15px] font-semibold text-plum-900">Buku Tamu</span>
  </header>

  <main class="mx-auto max-w-7xl px-4 py-8 sm:px-8 lg:py-10 print:p-0">
    @include('layouts.flash')
    @yield('content')
  </main>
</div>

@else

<div class="min-h-screen bg-silver-50 lg:grid lg:grid-cols-[24rem_1fr] xl:grid-cols-[28rem_1fr]">
  <aside class="panel-plum relative flex items-center justify-between px-5 py-4 lg:sticky lg:top-0 lg:h-screen lg:flex-col lg:items-stretch lg:px-10 lg:py-10">
    <a href="{{ route('tamu') }}" class="flex items-center gap-3 text-white">
      <span class="silver-sheen flex size-10 shrink-0 items-center justify-center rounded-xl text-plum-900 shadow-lg shadow-black/30">
        <x-icon name="book" :stroke="2"/>
      </span>
      <span class="min-w-0 leading-tight">
        <span class="line-clamp-2 block font-display text-[15px] font-semibold">{{ config('app.name') }}</span>
        <span class="block text-xs text-silver-400">Buku tamu digital</span>
      </span>
    </a>

    <div class="hidden lg:block">
      <div id="clockTime" class="font-display text-6xl font-semibold tabular-nums tracking-tight text-white xl:text-7xl">{{ now()->format('H:i') }}</div>
      <div id="clockDate" class="mt-3 text-silver-300"></div>
      <div class="silver-sheen mt-8 h-px w-20"></div>
    </div>

    <div class="hidden text-sm leading-relaxed text-silver-400 lg:block">
      <p>Data Anda hanya digunakan untuk keperluan pencatatan kunjungan sekolah.</p>
      @unless(request()->routeIs('login'))
        <a href="{{ route('login') }}" class="mt-4 inline-flex items-center gap-1.5 font-medium text-silver-200 transition hover:text-white">Masuk sebagai petugas <x-icon name="arrow-right" size="size-4"/></a>
      @endunless
    </div>
  </aside>

  <main class="px-5 py-8 sm:px-10 lg:px-14 lg:py-14">
    <div class="mx-auto w-full max-w-2xl">
      @include('layouts.flash')
      @yield('content')
    </div>
  </main>
</div>
@endauth

<script>
  // Sidebar (mobile)
  (() => {
    const btn = document.getElementById('navBtn'), scrim = document.getElementById('navScrim');
    if (!btn) return;
    const set = open => { document.body.classList.toggle('nav-open', open); btn.setAttribute('aria-expanded', open); };
    btn.addEventListener('click', () => set(!document.body.classList.contains('nav-open')));
    scrim.addEventListener('click', () => set(false));
    document.addEventListener('keydown', e => { if (e.key === 'Escape') set(false); });
  })();
  // Jam & tanggal (halaman tamu)
  (() => {
    const t = document.getElementById('clockTime'), d = document.getElementById('clockDate');
    if (!t) return;
    const tick = () => {
      const n = new Date();
      t.textContent = n.toLocaleTimeString('id-ID', {hour: '2-digit', minute: '2-digit', hour12: false}).replace('.', ':');
      d.textContent = n.toLocaleDateString('id-ID', {weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'});
    };
    tick(); setInterval(tick, 10000);
  })();
</script>
@stack('scripts')
</body>
</html>

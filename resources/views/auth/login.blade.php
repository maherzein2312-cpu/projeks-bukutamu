@extends('layouts.app')
@section('title', 'Login')
@section('content')
<div class="mx-auto max-w-md pt-4 sm:pt-16">
  <header class="mb-8">
    <h1 class="font-display text-3xl font-semibold text-plum-900">Masuk petugas</h1>
    <p class="mt-2 text-silver-600">Kelola data kunjungan tamu {{ config('app.name') }}.</p>
  </header>

  <form method="post" class="card space-y-5 p-6 sm:p-8">@csrf
    <div>
      <label class="label" for="email">Email</label>
      <input id="email" class="input" type="email" name="email" value="{{ old('email') }}" placeholder="nama@sekolah.sch.id" autocomplete="username" required autofocus>
    </div>
    <div>
      <label class="label" for="password">Password</label>
      <input id="password" class="input" type="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required>
    </div>
    <label class="flex cursor-pointer items-center gap-2.5 text-sm text-silver-700">
      <input type="checkbox" name="remember" class="size-4 rounded border-silver-300 accent-brand-600"> Ingat saya di perangkat ini
    </label>
    <button class="btn btn-primary w-full py-3">Masuk</button>
  </form>

  <p class="mt-6 text-sm"><a href="{{ route('tamu') }}" class="inline-flex items-center gap-1.5 text-silver-600 transition hover:text-brand-700"><x-icon name="arrow-left" size="size-4"/> Kembali ke halaman tamu</a></p>
</div>
@endsection

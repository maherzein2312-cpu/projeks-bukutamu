@extends('layouts.app')
@section('title', 'Berhasil')
@section('content')
<div class="mx-auto max-w-md pt-2 sm:pt-10">
  <div class="text-center">
    <div class="mx-auto flex size-14 items-center justify-center rounded-full bg-emerald-100 text-emerald-700 ring-8 ring-emerald-50">
      <x-icon name="check" size="size-7" :stroke="2.4"/>
    </div>
    <h1 class="mt-6 text-2xl font-semibold text-plum-900">Terima kasih, {{ $visit->nama }}</h1>
    <p class="mt-1 text-silver-600">Kunjungan Anda tercatat pukul {{ $visit->jam_masuk->format('H:i') }}.</p>
  </div>

  {{-- Tiket antrean --}}
  <div class="relative mt-8 overflow-hidden rounded-2xl border border-silver-200 bg-white shadow-card">
    <div class="silver-sheen flex items-center justify-between px-6 py-3 text-sm font-medium text-plum-900">
      <span>Tanda masuk tamu</span>
      <span class="tabular-nums">{{ $visit->jam_masuk->format('d/m/Y') }}</span>
    </div>

    <div class="px-6 pb-9 pt-8 text-center">
      <div class="text-sm text-silver-600">Nomor antrean</div>
      <div class="mt-1 font-display text-7xl font-semibold tabular-nums tracking-tight text-plum-900">{{ str_pad($visit->nomor_antrean, 3, '0', STR_PAD_LEFT) }}</div>
    </div>

    <div class="relative">
      <div class="mx-6 border-t-2 border-dashed border-silver-300"></div>
      <span class="absolute -left-3 top-0 size-6 -translate-y-1/2 rounded-full border border-silver-200 bg-silver-50"></span>
      <span class="absolute -right-3 top-0 size-6 -translate-y-1/2 rounded-full border border-silver-200 bg-silver-50"></span>
    </div>

    <div class="flex items-center justify-between gap-4 px-6 py-5 text-sm">
      <span class="text-silver-600">Menemui</span>
      <strong class="text-right font-semibold text-plum-900">{{ $visit->staff->nama }}</strong>
    </div>
  </div>

  <p class="mt-6 text-center text-sm text-silver-700">Silakan menuju <strong class="font-semibold text-plum-900">ruang tunggu</strong>. Petugas akan memanggil Anda.</p>
  <div class="mt-6 text-center"><a href="{{ route('tamu') }}" class="btn btn-outline">Isi untuk tamu lain</a></div>
</div>
@endsection

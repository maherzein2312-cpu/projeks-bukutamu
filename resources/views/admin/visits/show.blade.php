@extends('layouts.app')
@section('title', 'Detail Kunjungan')
@section('content')
<a href="{{ route('admin.kunjungan.index') }}" class="mb-5 inline-flex items-center gap-1.5 text-sm text-silver-600 transition hover:text-brand-700"><x-icon name="arrow-left" size="size-4"/> Kembali ke data kunjungan</a>
<div class="grid gap-6 lg:grid-cols-3">
  <aside class="space-y-4">
    <div class="card overflow-hidden"><img src="{{ asset('storage/'.$visit->foto) }}" alt="Foto {{ $visit->nama }}" class="aspect-[4/3] w-full object-cover"></div>
    <div class="card p-4">
      <div class="mb-2 text-xs font-medium text-silver-600">Tanda tangan</div>
      <img src="{{ asset('storage/'.$visit->tanda_tangan) }}" alt="Tanda tangan {{ $visit->nama }}" class="w-full rounded-lg border border-dashed border-silver-300 bg-white">
    </div>
  </aside>

  <div class="space-y-6 lg:col-span-2">
    <div class="card p-6 sm:p-8">
      <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
          <h1 class="text-2xl font-semibold text-plum-900">{{ $visit->nama }}</h1>
          <p class="mt-1 text-silver-600">{{ $visit->instansi }}</p>
        </div>
        <div class="flex items-center gap-2">
          <span class="badge badge-brand">{{ $visit->kategori_label }}</span>
          @if($visit->jam_keluar)<span class="badge badge-ok">Selesai</span>@else<span class="badge badge-warn">Di sekolah</span>@endif
        </div>
      </div>
      <dl class="mt-7 grid gap-x-8 gap-y-5 border-t border-silver-200 pt-7 sm:grid-cols-2">
        @foreach([
          ['No. antrean', str_pad($visit->nomor_antrean, 3, '0', STR_PAD_LEFT)],
          ['No. HP', $visit->no_hp],
          ['Pihak yang dituju', $visit->staff->nama],
          ['Penilaian', \App\Models\Visit::RATING[$visit->rating] ?? '-'],
          ['Masuk', $visit->jam_masuk->format('d/m/Y H:i')],
          ['Keluar', ($visit->jam_keluar?->format('d/m/Y H:i') ?? '-').($visit->durasi ? ' ('.$visit->durasi.')' : '')],
        ] as [$dt, $dd])
          <div><dt class="text-xs font-medium text-silver-600">{{ $dt }}</dt><dd class="mt-1 font-semibold text-plum-900">{{ $dd }}</dd></div>
        @endforeach
        <div class="sm:col-span-2"><dt class="text-xs font-medium text-silver-600">Keperluan</dt><dd class="mt-1.5 rounded-lg border border-silver-200 bg-silver-50 p-4 text-silver-800">{{ $visit->keperluan }}</dd></div>
      </dl>
    </div>

    @unless($visit->jam_keluar)
    <form method="post" action="{{ route('admin.kunjungan.checkout', $visit) }}" class="card border-emerald-200 bg-emerald-50/50 p-6">@csrf
      <h2 class="font-semibold text-plum-900">Check-out</h2>
      <p class="mb-4 text-sm text-silver-600">Bagaimana layanan kami?</p>
      <div class="flex flex-wrap gap-2">
        @foreach(\App\Models\Visit::RATING as $k => $l)
          <div><input type="radio" class="peer sr-only" name="rating" id="r{{ $k }}" value="{{ $k }}">
          <label class="choice choice-ok px-5 py-3 text-base" for="r{{ $k }}">{{ $l }}</label></div>
        @endforeach
      </div>
      <button class="btn btn-success mt-5"><x-icon name="check" size="size-4" :stroke="2.4"/> Catat jam keluar</button>
    </form>
    @endunless

    <div class="flex flex-wrap gap-2">
      <a class="btn btn-outline" target="_blank" href="{{ route('admin.kunjungan.badge', $visit) }}"><x-icon name="printer" size="size-4"/> Cetak badge</a>
      @if(auth()->user()->role === 'admin')
        <a class="btn btn-soft" href="{{ route('admin.kunjungan.edit', $visit) }}"><x-icon name="edit" size="size-4"/> Edit</a>
        <form method="post" action="{{ route('admin.kunjungan.destroy', $visit) }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')
          <button class="btn btn-danger"><x-icon name="trash" size="size-4"/> Hapus</button></form>
      @endif
    </div>
  </div>
</div>
@endsection

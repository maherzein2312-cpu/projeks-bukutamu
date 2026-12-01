@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="mb-8 flex flex-wrap items-end justify-between gap-3">
  <div>
    <h1 class="text-2xl font-semibold text-plum-900">Dashboard</h1>
    <p class="mt-1 text-sm text-silver-600">Ringkasan kunjungan tamu {{ config('app.name') }}</p>
  </div>
  <a href="{{ route('admin.kunjungan.index') }}" class="btn btn-outline">Lihat semua data <x-icon name="arrow-right" size="size-4"/></a>
</div>

<section class="card mb-6 grid divide-y divide-silver-200 sm:grid-cols-3 sm:divide-x sm:divide-y-0" aria-label="Statistik kunjungan">
  @foreach([
    ['Tamu hari ini', $hariIni, 'user', false],
    ['Tamu bulan ini', $bulanIni, 'calendar', false],
    ['Masih di sekolah', $masihDi->count(), 'clock', true],
  ] as [$label, $val, $icon, $live])
    <div class="p-6">
      <div class="flex items-center gap-2 text-sm font-medium text-silver-600">
        <span class="flex size-8 items-center justify-center rounded-lg bg-brand-50 text-brand-600"><x-icon :name="$icon" size="size-[18px]"/></span>
        {{ $label }}
        @if($live && $val > 0)<span class="ml-auto size-2 animate-pulse rounded-full bg-amber-500" title="Ada tamu aktif"></span>@endif
      </div>
      <div class="mt-4 font-display text-4xl font-semibold tabular-nums tracking-tight text-plum-900">{{ $val }}</div>
    </div>
  @endforeach
</section>

<div class="grid gap-6 lg:grid-cols-5">
  <div class="card p-6 lg:col-span-2">
    <h2 class="font-semibold text-plum-900">Kunjungan per kategori</h2>
    <p class="mb-4 text-xs text-silver-600">Bulan ini</p>
    <div class="mx-auto max-w-[260px]"><canvas id="chart"></canvas></div>
    <div class="mt-6 border-t border-silver-200 pt-5">
      <h3 class="mb-3 text-sm font-semibold text-plum-900">Kepuasan layanan <span class="font-normal text-silver-600">· bulan ini</span></h3>
      <div class="grid grid-cols-3 gap-2">
        @foreach(\App\Models\Visit::RATING as $k => $l)
          <div class="rounded-lg border border-silver-200 bg-silver-50 px-2 py-3 text-center">
            <div class="font-display text-xl font-semibold tabular-nums text-plum-900">{{ $puas[$k] ?? 0 }}</div>
            <div class="mt-0.5 text-xs text-silver-600">{{ $l }}</div>
          </div>
        @endforeach
      </div>
    </div>
  </div>

  <div class="card overflow-hidden lg:col-span-3">
    <div class="flex items-center justify-between gap-3 border-b border-silver-200 px-6 py-4">
      <div>
        <h2 class="font-semibold text-plum-900">Tamu yang masih berada di sekolah</h2>
        <p class="text-xs text-silver-600">Belum melakukan check-out</p>
      </div>
      <span class="badge badge-warn"><span class="size-1.5 animate-pulse rounded-full bg-amber-500"></span>{{ $masihDi->count() }} aktif</span>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full">
        <thead class="border-b border-silver-200 bg-silver-50"><tr><th class="th">No.</th><th class="th">Nama</th><th class="th">Dituju</th><th class="th">Masuk</th><th class="th"><span class="sr-only">Aksi</span></th></tr></thead>
        <tbody class="divide-y divide-silver-100">
        @forelse($masihDi as $v)
          <tr class="transition hover:bg-brand-50/40">
            <td class="td"><span class="inline-flex size-8 items-center justify-center rounded-lg bg-brand-50 text-xs font-bold tabular-nums text-brand-700">{{ $v->nomor_antrean }}</span></td>
            <td class="td"><a href="{{ route('admin.kunjungan.show', $v) }}" class="font-semibold text-plum-900 hover:text-brand-600">{{ $v->nama }}</a><div class="text-xs text-silver-600">{{ $v->instansi }}</div></td>
            <td class="td text-silver-700">{{ $v->staff->nama }}</td>
            <td class="td tabular-nums text-silver-700">{{ $v->jam_masuk->format('H:i') }}</td>
            <td class="td text-right"><a class="btn btn-soft btn-sm" href="{{ route('admin.kunjungan.show', $v) }}">Check-out</a></td>
          </tr>
        @empty
          <tr><td colspan="5" class="px-5 py-14 text-center">
            <x-icon name="check" size="size-8" class="mx-auto text-silver-400"/>
            <div class="mt-3 text-sm text-silver-600">Tidak ada tamu di sekolah saat ini.</div>
          </td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
Chart.defaults.font.family = "'Plus Jakarta Sans', system-ui, sans-serif";
Chart.defaults.color = '#565869';
new Chart(document.getElementById('chart'), {type: 'doughnut',
  data: {labels: @json($labels), datasets: [{data: @json($data),
    backgroundColor: ['#6e3fc1', '#a381e6', '#aeb0c1', '#372067', '#c0a7f1', '#6f7186', '#dacbf8'],
    borderWidth: 3, borderColor: '#ffffff', hoverOffset: 6}]},
  options: {cutout: '68%', plugins: {legend: {position: 'bottom', labels: {usePointStyle: true, pointStyle: 'circle', padding: 16, boxWidth: 8}}}}});
</script>
@endpush

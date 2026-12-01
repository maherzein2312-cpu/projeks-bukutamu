@extends('layouts.app')
@section('title', 'Data Kunjungan')
@section('content')
<div class="mb-6 flex flex-wrap items-end justify-between gap-3">
  <div>
    <h1 class="text-2xl font-semibold text-plum-900">Data kunjungan</h1>
    <p class="mt-1 text-sm text-silver-600">{{ $visits->total() }} catatan kunjungan</p>
  </div>
  @if(auth()->user()->role === 'admin')
  <div class="flex gap-2">
    <a class="btn btn-outline btn-sm" href="{{ route('admin.export.excel', request()->query()) }}"><x-icon name="download" size="size-4" class="text-emerald-600"/> Excel</a>
    <a class="btn btn-outline btn-sm" href="{{ route('admin.export.pdf', request()->query()) }}"><x-icon name="download" size="size-4" class="text-rose-600"/> PDF</a>
  </div>
  @endif
</div>

<form class="card mb-6 grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-12" method="get">
  <div class="relative lg:col-span-3">
    <x-icon name="search" size="size-4" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-silver-500"/>
    <input name="q" value="{{ request('q') }}" class="input pl-9" placeholder="Cari nama atau instansi" aria-label="Cari nama atau instansi">
  </div>
  <div class="lg:col-span-2"><input type="date" name="dari" value="{{ request('dari') }}" class="input" title="Dari tanggal" aria-label="Dari tanggal"></div>
  <div class="lg:col-span-2"><input type="date" name="sampai" value="{{ request('sampai') }}" class="input" title="Sampai tanggal" aria-label="Sampai tanggal"></div>
  <div class="lg:col-span-2"><select name="kategori" class="input" aria-label="Kategori"><option value="">Semua kategori</option>@foreach($kategori as $k=>$l)<option value="{{ $k }}" @selected(request('kategori')==$k)>{{ $l }}</option>@endforeach</select></div>
  <div class="lg:col-span-2"><select name="staff_id" class="input" aria-label="Guru atau staf"><option value="">Semua guru/staf</option>@foreach($staff as $s)<option value="{{ $s->id }}" @selected(request('staff_id')==$s->id)>{{ $s->nama }}</option>@endforeach</select></div>
  <div class="lg:col-span-1"><button class="btn btn-primary w-full">Cari</button></div>
  @if(auth()->user()->role === 'admin')<p class="text-xs text-silver-600 sm:col-span-2 lg:col-span-12">Ekspor mengikuti filter di atas. Isi rentang tanggal untuk rekap bulanan atau tahunan.</p>@endif
</form>

<div class="card overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full">
      <thead class="border-b border-silver-200 bg-silver-50"><tr><th class="th">Tamu</th><th class="th">Tanggal</th><th class="th">Kategori</th><th class="th">Dituju</th><th class="th">Masuk</th><th class="th">Keluar</th><th class="th"><span class="sr-only">Aksi</span></th></tr></thead>
      <tbody class="divide-y divide-silver-100">
      @forelse($visits as $v)
        <tr class="transition hover:bg-brand-50/40">
          <td class="td"><div class="flex items-center gap-3">
            <img src="{{ asset('storage/'.$v->foto) }}" alt="" loading="lazy" class="size-11 shrink-0 rounded-full object-cover ring-1 ring-silver-300">
            <div><div class="font-semibold text-plum-900">{{ $v->nama }}</div><div class="text-xs text-silver-600">{{ $v->instansi }}</div></div>
          </div></td>
          <td class="td whitespace-nowrap tabular-nums text-silver-700">{{ $v->jam_masuk->format('d/m/Y') }}</td>
          <td class="td"><span class="badge badge-muted">{{ $v->kategori_label }}</span></td>
          <td class="td text-silver-700">{{ $v->staff->nama }}</td>
          <td class="td tabular-nums text-silver-700">{{ $v->jam_masuk->format('H:i') }}</td>
          <td class="td">
            @if($v->jam_keluar)
              <div class="tabular-nums text-silver-700">{{ $v->jam_keluar->format('H:i') }}</div>
              <div class="text-xs text-silver-500">{{ $v->durasi }}</div>
            @else
              <span class="badge badge-warn"><span class="size-1.5 rounded-full bg-amber-500"></span>Di sekolah</span>
            @endif
          </td>
          <td class="td text-right"><a class="btn btn-soft btn-sm" href="{{ route('admin.kunjungan.show', $v) }}">Detail</a></td>
        </tr>
      @empty
        <tr><td colspan="7" class="px-5 py-16 text-center">
          <x-icon name="inbox" size="size-8" class="mx-auto text-silver-400"/>
          <div class="mt-3 text-sm text-silver-600">Tidak ada data yang cocok dengan filter.</div>
        </td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
</div>
<div class="mt-5">{{ $visits->links('pagination.silver') }}</div>
@endsection

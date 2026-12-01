@extends('layouts.app')
@section('title', 'Guru / Staf')
@section('content')
<div class="mb-6"><h1 class="text-2xl font-semibold text-plum-900">Guru / Staf</h1><p class="mt-1 text-sm text-silver-600">Daftar pihak yang dapat dituju tamu</p></div>
<div class="grid items-start gap-6 lg:grid-cols-3">
  <form method="post" action="{{ route('admin.staff.store') }}" class="card space-y-3 p-6">@csrf
    <h2 class="font-semibold text-plum-900">Tambah guru / staf</h2>
    <input name="nama" class="input" placeholder="Nama" aria-label="Nama" required>
    <input name="jabatan" class="input" placeholder="Jabatan (Guru / TU / Kepala Sekolah)" aria-label="Jabatan">
    <input name="whatsapp" class="input" placeholder="WhatsApp, cth 628123456789" aria-label="WhatsApp">
    <input name="email" type="email" class="input" placeholder="Email (opsional)" aria-label="Email">
    <button class="btn btn-primary w-full"><x-icon name="plus" size="size-4" :stroke="2.2"/> Simpan</button>
  </form>
  <div class="card overflow-hidden lg:col-span-2"><div class="overflow-x-auto"><table class="w-full">
    <thead class="border-b border-silver-200 bg-silver-50"><tr><th class="th">Nama</th><th class="th">Jabatan</th><th class="th">WhatsApp</th><th class="th"><span class="sr-only">Aksi</span></th></tr></thead>
    <tbody class="divide-y divide-silver-100">
    @foreach($staff as $s)
      <tr class="transition hover:bg-brand-50/40">
        <td class="td"><div class="flex items-center gap-3"><span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-brand-100 text-sm font-bold text-brand-700">{{ strtoupper(mb_substr($s->nama, 0, 1)) }}</span><span class="font-semibold text-plum-900">{{ $s->nama }}</span></div></td>
        <td class="td text-silver-700">{{ $s->jabatan ?: '-' }}</td>
        <td class="td tabular-nums text-silver-700">{{ $s->whatsapp ?: '-' }}</td>
        <td class="td text-right"><form method="post" action="{{ route('admin.staff.destroy', $s) }}" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form></td>
      </tr>
    @endforeach
    </tbody></table></div></div>
</div>
@endsection

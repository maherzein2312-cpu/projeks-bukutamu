@extends('layouts.app')
@section('title', 'Edit Kunjungan')
@section('content')
<div class="mx-auto max-w-3xl">
  <a href="{{ route('admin.kunjungan.show', $visit) }}" class="mb-5 inline-flex items-center gap-1.5 text-sm text-silver-600 transition hover:text-brand-700"><x-icon name="arrow-left" size="size-4"/> Kembali</a>
  <div class="card p-6 sm:p-8">
    <h1 class="text-xl font-semibold text-plum-900">Edit data kunjungan</h1>
    <p class="mb-6 mt-1 text-sm text-silver-600">Perbarui informasi tamu {{ $visit->nama }}.</p>
    <form method="post" action="{{ route('admin.kunjungan.update', $visit) }}" class="grid gap-4 sm:grid-cols-2">@csrf @method('PUT')
      <div><label class="label" for="nama">Nama</label><input id="nama" name="nama" class="input" value="{{ old('nama', $visit->nama) }}" required></div>
      <div><label class="label" for="instansi">Instansi</label><input id="instansi" name="instansi" class="input" value="{{ old('instansi', $visit->instansi) }}" required></div>
      <div><label class="label" for="no_hp">No. HP</label><input id="no_hp" name="no_hp" class="input" value="{{ old('no_hp', $visit->no_hp) }}" required></div>
      <div><label class="label" for="kategori">Kategori</label><select id="kategori" name="kategori" class="input">@foreach($kategori as $k=>$l)<option value="{{ $k }}" @selected(old('kategori',$visit->kategori)==$k)>{{ $l }}</option>@endforeach</select></div>
      <div class="sm:col-span-2"><label class="label" for="staff_id">Pihak yang dituju</label><select id="staff_id" name="staff_id" class="input">@foreach($staff as $s)<option value="{{ $s->id }}" @selected(old('staff_id',$visit->staff_id)==$s->id)>{{ $s->nama }}</option>@endforeach</select></div>
      <div class="sm:col-span-2"><label class="label" for="keperluan">Keperluan</label><textarea id="keperluan" name="keperluan" class="input" rows="3" required>{{ old('keperluan', $visit->keperluan) }}</textarea></div>
      <div class="flex gap-2 border-t border-silver-200 pt-5 sm:col-span-2"><button class="btn btn-primary">Simpan perubahan</button><a class="btn btn-outline" href="{{ route('admin.kunjungan.show', $visit) }}">Batal</a></div>
    </form>
  </div>
</div>
@endsection

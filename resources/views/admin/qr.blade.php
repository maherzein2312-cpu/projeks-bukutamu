@extends('layouts.app')
@section('title', 'QR Code')
@section('content')
<div class="mx-auto mt-2 max-w-md text-center">
  <div class="card p-8">
    <span class="badge badge-brand print:hidden">Cetak &amp; tempel di gerbang / resepsionis</span>
    <h1 class="mt-4 text-2xl font-semibold text-plum-900">Scan untuk mengisi buku tamu</h1>
    <div class="silver-sheen mx-auto my-7 inline-block rounded-3xl p-[3px]">
      <div class="rounded-[1.3rem] bg-white p-5">{!! $svg !!}</div>
    </div>
    <p class="break-all text-sm text-silver-600">{{ url('/') }}</p>
    <button class="btn btn-primary mt-6 print:hidden" onclick="window.print()"><x-icon name="printer" size="size-4"/> Cetak</button>
  </div>
</div>
@endsection

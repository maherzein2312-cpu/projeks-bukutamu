@extends('layouts.app')
@section('title', 'Isi Buku Tamu')
@section('content')
<header class="mb-8">
  <h1 class="font-display text-3xl font-semibold text-plum-900 sm:text-4xl">Isi buku tamu</h1>
  <p class="mt-2 max-w-lg text-silver-600">Lengkapi data berikut sebelum bertemu pihak sekolah. Hanya butuh sekitar satu menit.</p>
</header>

<form method="post" action="{{ route('tamu.simpan') }}" id="form" class="card divide-y divide-silver-200">
  @csrf

  {{-- 1. Data diri --}}
  <section class="p-5 sm:p-8">
    <div class="mb-5 flex items-center gap-3"><span class="step">1</span><h2 class="text-lg font-semibold text-plum-900">Data diri</h2></div>
    <div class="grid gap-4 sm:grid-cols-2">
      <div>
        <label class="label" for="nama">Nama lengkap</label>
        <input id="nama" name="nama" class="input" placeholder="Nama Anda" autocomplete="name" value="{{ old('nama') }}" required>
      </div>
      <div>
        <label class="label" for="instansi">Asal instansi / alamat</label>
        <input id="instansi" name="instansi" class="input" placeholder="Instansi atau alamat" autocomplete="organization" value="{{ old('instansi') }}" required>
      </div>
      <div class="sm:col-span-2">
        <label class="label" for="no_hp">No. WhatsApp / telepon</label>
        <input id="no_hp" name="no_hp" type="tel" class="input" placeholder="08xxxxxxxxxx" autocomplete="tel" value="{{ old('no_hp') }}" required>
      </div>
    </div>
  </section>

  {{-- 2. Keperluan --}}
  <section class="p-5 sm:p-8">
    <div class="mb-5 flex items-center gap-3"><span class="step">2</span><h2 class="text-lg font-semibold text-plum-900">Keperluan kunjungan</h2></div>
    <div class="space-y-5">
      <div>
        <label class="label" for="staff_id">Pihak yang dituju</label>
        <select id="staff_id" name="staff_id" class="input" required>
          <option value="">Pilih guru / staf…</option>
          @foreach($staff as $s)<option value="{{ $s->id }}" @selected(old('staff_id') == $s->id)>{{ $s->nama }}{{ $s->jabatan ? ' — '.$s->jabatan : '' }}</option>@endforeach
        </select>
      </div>
      <fieldset>
        <legend class="label">Kategori tamu</legend>
        <div class="flex flex-wrap gap-2">
          @foreach($kategori as $k => $label)
            <div>
              <input type="radio" class="peer sr-only" name="kategori" id="k{{ $k }}" value="{{ $k }}" @checked(old('kategori') == $k) required>
              <label class="choice" for="k{{ $k }}">{{ $label }}</label>
            </div>
          @endforeach
        </div>
      </fieldset>
      <div>
        <label class="label" for="keperluan">Keperluan</label>
        <textarea id="keperluan" name="keperluan" rows="3" class="input" placeholder="Jelaskan singkat tujuan kunjungan Anda" required>{{ old('keperluan') }}</textarea>
      </div>
    </div>
  </section>

  {{-- 3. Verifikasi --}}
  <section class="p-5 sm:p-8">
    <div class="mb-5 flex items-center gap-3"><span class="step">3</span><h2 class="text-lg font-semibold text-plum-900">Verifikasi</h2></div>
    <div class="grid gap-6 md:grid-cols-2">
      <div>
        <span class="label">Foto selfie</span>
        <div class="overflow-hidden rounded-xl border border-silver-300 bg-plum-950">
          <div class="relative aspect-[4/3]">
            <video id="video" autoplay playsinline muted class="absolute inset-0 size-full -scale-x-100 object-cover"></video>
            <img id="preview" class="absolute inset-0 hidden size-full object-cover" alt="Hasil foto">
            <div id="guide" class="pointer-events-none absolute inset-0 grid place-items-center">
              <div class="aspect-[3/4] h-[78%] rounded-[50%] border-2 border-dashed border-white/50"></div>
            </div>
          </div>
        </div>
        <div class="mt-3 flex gap-2">
          <button type="button" id="snap" class="btn btn-soft flex-1"><x-icon name="camera" size="size-4"/> Ambil foto</button>
          <button type="button" id="retake" class="btn btn-outline hidden flex-1"><x-icon name="refresh" size="size-4"/> Ulangi foto</button>
        </div>
        <div id="camErr" class="mt-2 text-sm text-rose-600" role="alert"></div>
        <input type="hidden" name="foto" id="foto">
      </div>

      <div>
        <span class="label">Tanda tangan</span>
        <div class="relative overflow-hidden rounded-xl border border-dashed border-silver-400 bg-white">
          <canvas id="pad" width="500" height="375" class="relative z-10 aspect-[4/3] w-full cursor-crosshair" style="touch-action:none"></canvas>
          <div id="padHint" class="pointer-events-none absolute inset-x-6 bottom-12 border-b border-silver-300 pb-2 text-center text-sm text-silver-500">Tanda tangan di sini</div>
        </div>
        <div class="mt-3"><button type="button" id="clear" class="btn btn-outline w-full"><x-icon name="trash" size="size-4"/> Hapus tanda tangan</button></div>
        <input type="hidden" name="tanda_tangan" id="ttd">
      </div>
    </div>
  </section>

  <div class="rounded-b-2xl bg-silver-50 p-5 sm:px-8 sm:py-6">
    <button class="btn btn-primary w-full py-3.5 text-base">Kirim buku tamu <x-icon name="arrow-right" size="size-4" :stroke="2.2"/></button>
  </div>
</form>
@endsection

@push('scripts')
<script>
const $ = id => document.getElementById(id);
// ---- Webcam (butuh HTTPS atau localhost) ----
const video = $('video'), preview = $('preview');
navigator.mediaDevices?.getUserMedia({video: {facingMode: 'user'}, audio: false})
  .then(s => video.srcObject = s)
  .catch(() => $('camErr').textContent = 'Kamera tidak dapat diakses. Izinkan akses kamera & gunakan HTTPS.');
$('snap').onclick = () => {
  if (!video.videoWidth) return;
  const c = document.createElement('canvas'); c.width = 640; c.height = 480;
  c.getContext('2d').drawImage(video, 0, 0, 640, 480);
  $('foto').value = c.toDataURL('image/jpeg', 0.8);
  preview.src = $('foto').value; preview.classList.remove('hidden'); video.classList.add('hidden'); $('guide').classList.add('hidden');
  $('snap').classList.add('hidden'); $('retake').classList.remove('hidden');
};
$('retake').onclick = () => {
  $('foto').value = ''; preview.classList.add('hidden'); video.classList.remove('hidden'); $('guide').classList.remove('hidden');
  $('snap').classList.remove('hidden'); $('retake').classList.add('hidden');
};
// ---- Tanda tangan ----
const pad = $('pad'), ctx = pad.getContext('2d'); let drawing = false, signed = false;
ctx.lineWidth = 2.5; ctx.lineCap = 'round'; ctx.lineJoin = 'round'; ctx.strokeStyle = '#1f1238';
const pos = e => { const r = pad.getBoundingClientRect(); return [(e.clientX - r.left) * pad.width / r.width, (e.clientY - r.top) * pad.height / r.height]; };
pad.addEventListener('pointerdown', e => { drawing = true; $('padHint').classList.add('hidden'); ctx.beginPath(); ctx.moveTo(...pos(e)); pad.setPointerCapture(e.pointerId); });
pad.addEventListener('pointermove', e => { if (!drawing) return; ctx.lineTo(...pos(e)); ctx.stroke(); signed = true; });
['pointerup', 'pointercancel'].forEach(t => pad.addEventListener(t, () => drawing = false));
$('clear').onclick = () => { ctx.clearRect(0, 0, pad.width, pad.height); signed = false; $('ttd').value = ''; $('padHint').classList.remove('hidden'); };
// ---- Submit ----
$('form').addEventListener('submit', e => {
  if (!$('foto').value) { e.preventDefault(); return alert('Silakan ambil foto selfie dahulu.'); }
  if (!signed) { e.preventDefault(); return alert('Silakan bubuhkan tanda tangan.'); }
  $('ttd').value = pad.toDataURL('image/png');
});
</script>
@endpush

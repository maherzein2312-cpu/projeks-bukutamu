<!doctype html>
<html lang="id"><head><meta charset="utf-8"><title>Badge Tamu</title>
<link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,700|sora:600,700&display=swap" rel="stylesheet">
<style>
  @page { size: 90mm 60mm; margin: 0 }
  body { font-family: 'Plus Jakarta Sans', Arial, sans-serif; margin: 0; width: 90mm; height: 60mm; box-sizing: border-box; padding: 4mm; border: 1px solid #ccceda; text-align: center; color: #3f4152 }
  h1 { margin: 0; font-family: 'Sora', Arial, sans-serif; font-size: 11pt; letter-spacing: .3pt; background: #1f1238; color: #f7f7fa; padding: 2mm; border-radius: 2mm; border-bottom: 1.2mm solid #aeb0c1 }
  .n { font-family: 'Sora', Arial, sans-serif; font-size: 19pt; color: #1f1238; font-weight: bold; margin: 3mm 0 1mm }
  .s { font-size: 10pt; margin: 1mm 0 }
  .s b { color: #6e3fc1 }
</style></head>
<body onload="window.print()">
  <h1>TAMU — {{ config('app.name') }}</h1>
  <div class="n">{{ $visit->nama }}</div>
  <div class="s">{{ $visit->instansi }}</div>
  <div class="s">Tujuan: <b>{{ $visit->staff->nama }}</b></div>
  <div class="s">{{ $visit->jam_masuk->format('d/m/Y H:i') }} · No. {{ str_pad($visit->nomor_antrean, 3, '0', STR_PAD_LEFT) }}</div>
</body></html>

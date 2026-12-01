@if(session('ok'))
  <div role="status" class="mb-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
    <x-icon name="check" size="size-5" class="mt-0.5 shrink-0 text-emerald-600" :stroke="2.2"/>
    <span>{{ session('ok') }}</span>
  </div>
@endif
@if($errors->any())
  <div role="alert" class="mb-6 flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-900">
    <x-icon name="alert" size="size-5" class="mt-0.5 shrink-0 text-rose-600"/>
    <div>
      <div class="font-semibold">Mohon periksa kembali isian Anda:</div>
      <ul class="mt-1 list-inside list-disc space-y-0.5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
  </div>
@endif

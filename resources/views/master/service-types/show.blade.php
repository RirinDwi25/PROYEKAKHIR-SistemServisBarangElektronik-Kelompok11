@extends(auth()->user()->hasRole('customer') ? 'layouts.customer' : 'layouts.internal')
@section('title','Detail jenis layanan')
@section('content')
<a class="text-royal text-sm font-semibold" href="{{ route('master.service-types.index') }}">Kembali ke jenis layanan</a>
<div class="flex flex-wrap items-center justify-between gap-3 mt-3 mb-6"><h1 class="text-2xl font-extrabold">Detail jenis layanan</h1>@can('update',$record)<x-button :href="route('master.service-types.edit',$record)">Edit data</x-button>@endcan</div>
<x-card class="max-w-4xl"><dl class="grid sm:grid-cols-2 gap-4"><div class="border-b border-slate-100 pb-3"><dt class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Nama</dt><dd class="text-slate-900 mt-1 break-words">{{ $record->name }}</dd></div>
<div class="border-b border-slate-100 pb-3"><dt class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Harga</dt><dd class="text-slate-900 mt-1 break-words">Rp {{ number_format((float)$record->price,2,",",".") }}</dd></div>
<div class="border-b border-slate-100 pb-3"><dt class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Status</dt><dd class="text-slate-900 mt-1 break-words">{{ $record->is_active?'Aktif':'Nonaktif' }}</dd></div>
<div class="border-b border-slate-100 pb-3"><dt class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Rincian estimasi</dt><dd class="text-slate-900 mt-1 break-words">{{ $record->estimate_items_count }}</dd></div></dl>
<div class="border-t border-slate-200 mt-5 pt-4"><x-master-delete :record="$record" resource="service-types" :blocked="$record->estimate_items_count > 0" reason="Layanan memiliki riwayat estimasi. Nonaktifkan melalui Edit sebagai alternatif."/></div></x-card>
@endsection

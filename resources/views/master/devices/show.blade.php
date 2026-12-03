@extends(auth()->user()->hasRole('customer') ? 'layouts.customer' : 'layouts.internal')
@section('title','Detail barang elektronik')
@section('content')
<a class="text-royal text-sm font-semibold" href="{{ route('master.devices.index') }}">Kembali ke barang elektronik</a>
<div class="flex flex-wrap items-center justify-between gap-3 mt-3 mb-6"><h1 class="text-2xl font-extrabold">Detail barang elektronik</h1>@can('update',$record)<x-button :href="route('master.devices.edit',$record)">Edit data</x-button>@endcan</div>
<x-card class="max-w-4xl"><dl class="grid sm:grid-cols-2 gap-4"><div class="border-b border-slate-100 pb-3"><dt class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Merek</dt><dd class="text-slate-900 mt-1 break-words">{{ $record->brand }}</dd></div>
<div class="border-b border-slate-100 pb-3"><dt class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Model</dt><dd class="text-slate-900 mt-1 break-words">{{ $record->model }}</dd></div>
<div class="border-b border-slate-100 pb-3"><dt class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Kategori</dt><dd class="text-slate-900 mt-1 break-words">{{ $record->category->name }}</dd></div>
<div class="border-b border-slate-100 pb-3"><dt class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Nomor seri</dt><dd class="text-slate-900 mt-1 break-words">{{ $record->serial_number ?: "—" }}</dd></div>
<div class="border-b border-slate-100 pb-3"><dt class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Pemilik</dt><dd class="text-slate-900 mt-1 break-words">{{ $record->customer->name }}</dd></div>
<div class="border-b border-slate-100 pb-3"><dt class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Jumlah servis</dt><dd class="text-slate-900 mt-1 break-words">{{ $record->orders_count }}</dd></div></dl>
<div class="border-t border-slate-200 mt-5 pt-4"><x-master-delete :record="$record" resource="devices" :blocked="$record->orders_count > 0" reason="Barang memiliki riwayat servis sehingga tidak dapat dihapus."/></div></x-card>
@endsection

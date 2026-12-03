@extends(auth()->user()->hasRole('customer') ? 'layouts.customer' : 'layouts.internal')
@section('title','Detail kategori')
@section('content')
<a class="text-royal text-sm font-semibold" href="{{ route('master.categories.index') }}">Kembali ke kategori barang</a>
<div class="flex flex-wrap items-center justify-between gap-3 mt-3 mb-6"><h1 class="text-2xl font-extrabold">Detail kategori</h1>@can('update',$record)<x-button :href="route('master.categories.edit',$record)">Edit data</x-button>@endcan</div>
<x-card class="max-w-4xl"><dl class="grid sm:grid-cols-2 gap-4"><div class="border-b border-slate-100 pb-3"><dt class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Nama</dt><dd class="text-slate-900 mt-1 break-words">{{ $record->name }}</dd></div>
<div class="border-b border-slate-100 pb-3"><dt class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Deskripsi</dt><dd class="text-slate-900 mt-1 break-words">{{ $record->description ?: "—" }}</dd></div>
<div class="border-b border-slate-100 pb-3"><dt class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Jumlah barang</dt><dd class="text-slate-900 mt-1 break-words">{{ $record->devices_count }}</dd></div></dl>
<div class="flex flex-wrap gap-3 mt-6">@can('viewAny',\App\Models\ElectronicDevice::class)<x-button variant="secondary" :href="route('master.devices.index',['category_id'=>$record->id])">Lihat perangkat</x-button>@endcan</div>
<div class="border-t border-slate-200 mt-5 pt-4"><x-master-delete :record="$record" resource="categories" :blocked="$record->devices_count > 0" reason="Kategori masih digunakan oleh barang elektronik."/></div></x-card>
@endsection

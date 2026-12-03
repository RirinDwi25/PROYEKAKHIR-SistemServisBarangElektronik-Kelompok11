@extends(auth()->user()->hasRole('customer') ? 'layouts.customer' : 'layouts.internal')
@section('title','Detail pelanggan')
@section('content')
<a class="text-royal text-sm font-semibold" href="{{ route('master.customers.index') }}">Kembali ke pelanggan</a>
<div class="flex flex-wrap items-center justify-between gap-3 mt-3 mb-6"><h1 class="text-2xl font-extrabold">Detail pelanggan</h1>@can('update',$record)<x-button :href="route('master.customers.edit',$record)">Edit data</x-button>@endcan</div>
<x-card class="max-w-4xl"><dl class="grid sm:grid-cols-2 gap-4"><div class="border-b border-slate-100 pb-3"><dt class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Nama</dt><dd class="text-slate-900 mt-1 break-words">{{ $record->name }}</dd></div>
<div class="border-b border-slate-100 pb-3"><dt class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Telepon</dt><dd class="text-slate-900 mt-1 break-words">{{ $record->phone }}</dd></div>
<div class="border-b border-slate-100 pb-3"><dt class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Alamat</dt><dd class="text-slate-900 mt-1 break-words">{{ $record->address ?: "—" }}</dd></div>
<div class="border-b border-slate-100 pb-3"><dt class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Tipe</dt><dd class="text-slate-900 mt-1 break-words">{{ $record->user_id?'Terdaftar':'Walk-in' }}</dd></div>
<div class="border-b border-slate-100 pb-3"><dt class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Email akun</dt><dd class="text-slate-900 mt-1 break-words">{{ $record->user?->email ?? "—" }}</dd></div>
<div class="border-b border-slate-100 pb-3"><dt class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Jumlah barang</dt><dd class="text-slate-900 mt-1 break-words">{{ $record->devices_count }}</dd></div>
<div class="border-b border-slate-100 pb-3"><dt class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Jumlah transaksi</dt><dd class="text-slate-900 mt-1 break-words">{{ $record->orders_count }}</dd></div></dl>
<div class="flex flex-wrap gap-3 mt-6">@can('viewAny',\App\Models\ElectronicDevice::class)<x-button variant="secondary" :href="route('master.devices.index',['customer_id'=>$record->id])">Lihat perangkat pelanggan</x-button>@endcan @can('create',\App\Models\ElectronicDevice::class)<x-button :href="route('master.devices.create',['customer_id'=>$record->id])">Tambah perangkat</x-button>@endcan</div>
<div class="border-t border-slate-200 mt-5 pt-4"><x-master-delete :record="$record" resource="customers" :blocked="$record->user_id !== null || $record->devices_count > 0 || $record->orders_count > 0" reason="Pelanggan terdaftar atau yang memiliki perangkat/riwayat servis tidak dapat dihapus."/></div></x-card>
@endsection

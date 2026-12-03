@extends(auth()->user()->hasRole('customer') ? 'layouts.customer' : 'layouts.internal')
@section('title',$record->exists?'Edit barang elektronik':'Tambah barang elektronik')
@section('content')
<div class="max-w-2xl"><a class="text-royal text-sm font-semibold" href="{{ route('master.devices.index') }}">Kembali ke barang elektronik</a><h1 class="text-2xl font-extrabold mt-3 mb-6">{{ $record->exists?'Edit':'Tambah' }} barang elektronik</h1>
<x-card><x-form :action="$record->exists ? route('master.devices.update',$record) : route('master.devices.store')" :method="$record->exists?'PATCH':'POST'" class="space-y-5">
@if($record->exists)
 <div class="rounded-lg bg-slate-50 p-3"><p class="text-xs text-slate-500">Pemilik (tidak dapat dipindahkan)</p><p class="font-semibold">{{ $record->customer->name }}</p></div>
@elseif(auth()->user()->hasRole('customer'))
 <div class="rounded-lg bg-slate-50 p-3">Pemilik: akun pelanggan Anda. Sistem menetapkan pemilik secara otomatis.</div>
@else
 <x-select name="customer_id" label="Pemilik" :options="[''=>'Pilih pelanggan']+$customers" :value="$record->customer_id" required/>
@endif
<x-select name="category_id" label="Kategori" :options="[''=>'Pilih kategori']+$categories" :value="$record->category_id" required/>
@if(count($categories)===0)<p class="text-amber-700">Belum ada kategori. Hubungi pengelola master data.</p>@endif
<x-input name="brand" label="Merek" :value="$record->brand" required maxlength="255"/>
<x-input name="model" label="Model perangkat" :value="$record->model" required maxlength="255"/>
<x-input name="serial_number" label="Nomor seri (opsional)" :value="$record->serial_number" maxlength="255"/>
<div class="flex flex-wrap gap-3 pt-2"><x-button>Simpan</x-button><x-button variant="secondary" :href="route('master.devices.index')">Batal</x-button></div>
</x-form></x-card></div>
@endsection

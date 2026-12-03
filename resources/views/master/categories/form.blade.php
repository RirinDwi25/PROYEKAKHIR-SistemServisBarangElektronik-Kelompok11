@extends(auth()->user()->hasRole('customer') ? 'layouts.customer' : 'layouts.internal')
@section('title',$record->exists?'Edit kategori':'Tambah kategori')
@section('content')
<div class="max-w-2xl"><a class="text-royal text-sm font-semibold" href="{{ route('master.categories.index') }}">Kembali ke kategori barang</a><h1 class="text-2xl font-extrabold mt-3 mb-6">{{ $record->exists?'Edit':'Tambah' }} kategori</h1>
<x-card><x-form :action="$record->exists ? route('master.categories.update',$record) : route('master.categories.store')" :method="$record->exists?'PATCH':'POST'" class="space-y-5">
<x-input name="name" label="Nama kategori" :value="$record->name" required maxlength="255"/>
<x-textarea name="description" label="Deskripsi" :value="$record->description" maxlength="2000"/>
<div class="flex flex-wrap gap-3 pt-2"><x-button>Simpan</x-button><x-button variant="secondary" :href="route('master.categories.index')">Batal</x-button></div>
</x-form></x-card></div>
@endsection

@extends(auth()->user()->hasRole('customer') ? 'layouts.customer' : 'layouts.internal')
@section('title',$record->exists?'Edit pelanggan':'Tambah pelanggan')
@section('content')
<div class="max-w-2xl"><a class="text-royal text-sm font-semibold" href="{{ route('master.customers.index') }}">Kembali ke pelanggan</a><h1 class="text-2xl font-extrabold mt-3 mb-6">{{ $record->exists?'Edit':'Tambah' }} pelanggan</h1>
<x-card><x-form :action="$record->exists ? route('master.customers.update',$record) : route('master.customers.store')" :method="$record->exists?'PATCH':'POST'" class="space-y-5">
<x-input name="name" label="Nama pelanggan" :value="$record->name" required maxlength="255"/>
<x-input name="phone" label="Nomor telepon" type="tel" :value="$record->phone" required maxlength="32"/>
<x-textarea name="address" label="Alamat" :value="$record->address" maxlength="2000"/>
<p class="text-sm text-slate-500">{{ $record->exists && $record->user_id?'Nama akun terkait akan diselaraskan. Email, role dan status akun tidak berubah.':'Pelanggan walk-in dibuat tanpa akun. Akun pelanggan dibuat melalui registrasi.' }}</p>
<div class="flex flex-wrap gap-3 pt-2"><x-button>Simpan</x-button><x-button variant="secondary" :href="route('master.customers.index')">Batal</x-button></div>
</x-form></x-card></div>
@endsection

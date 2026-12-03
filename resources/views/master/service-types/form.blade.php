@extends(auth()->user()->hasRole('customer') ? 'layouts.customer' : 'layouts.internal')
@section('title',$record->exists?'Edit jenis layanan':'Tambah jenis layanan')
@section('content')
<div class="max-w-2xl"><a class="text-royal text-sm font-semibold" href="{{ route('master.service-types.index') }}">Kembali ke jenis layanan</a><h1 class="text-2xl font-extrabold mt-3 mb-6">{{ $record->exists?'Edit':'Tambah' }} jenis layanan</h1>
<x-card><x-form :action="$record->exists ? route('master.service-types.update',$record) : route('master.service-types.store')" :method="$record->exists?'PATCH':'POST'" class="space-y-5">
<x-input name="name" label="Nama layanan" :value="$record->name" required maxlength="255"/>
<x-input name="price" label="Harga (Rp)" type="number" :value="$record->price" required min="0" max="999999999999.99" step="0.01"/>
<x-select name="is_active" label="Status" :options="[1=>'Aktif',0=>'Nonaktif']" :value="(int)$record->is_active" required/>
<p class="text-sm text-slate-500">Perubahan tarif master tidak mengubah harga pada rincian estimasi yang telah tersimpan.</p>
<div class="flex flex-wrap gap-3 pt-2"><x-button>Simpan</x-button><x-button variant="secondary" :href="route('master.service-types.index')">Batal</x-button></div>
</x-form></x-card></div>
@endsection

@extends(auth()->user()->hasRole('customer') ? 'layouts.customer' : 'layouts.internal')
@section('title','Pelanggan')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6"><div><p class="uppercase tracking-widest text-xs font-bold text-royal">Master data</p><h1 class="text-2xl font-extrabold mt-1">Pelanggan</h1><p class="text-slate-500 mt-1">Kelola data pelanggan terdaftar dan pelanggan walk-in.</p></div>@can('create',\App\Models\Customer::class)<x-button :href="route('master.customers.create')">Tambah pelanggan</x-button>@endcan</div>
<x-master-filters :index-url="route('master.customers.index')" search-hint="Nama, telepon, alamat" :sort-options="['name'=>'Nama','phone'=>'Telepon','created_at'=>'Tanggal dibuat']">
<x-select name="type" label="Tipe pelanggan" :options="[''=>'Semua','registered'=>'Terdaftar','walkin'=>'Walk-in']" :value="request('type')"/>
</x-master-filters>
<p class="text-sm text-slate-500 mb-3">{{ $records->total() }} data ditemukan</p>
<x-table :headings="['Nama','Telepon','Tipe','Barang','Servis','Aksi']">
@forelse($records as $record)
<tr class="hover:bg-slate-50"><td class="px-4 py-3">{{ $record->name }}</td>
<td class="px-4 py-3">{{ $record->phone }}</td>
<td class="px-4 py-3"><x-badge :tone="$record->user_id?'success':'neutral'">{{ $record->user_id?'Terdaftar':'Walk-in' }}</x-badge></td>
<td class="px-4 py-3">{{ $record->devices_count }}</td>
<td class="px-4 py-3">{{ $record->orders_count }}</td><td class="px-4 py-3"><x-master-actions :record="$record" resource="customers"/></td></tr>
@empty<tr><td colspan="6"><x-empty-state title="Data tidak ditemukan"/></td></tr>@endforelse
</x-table>
<x-pagination :paginator="$records"/>
@endsection

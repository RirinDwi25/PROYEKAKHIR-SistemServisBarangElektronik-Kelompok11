@extends(auth()->user()->hasRole('customer') ? 'layouts.customer' : 'layouts.internal')
@section('title','Kategori barang')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6"><div><p class="uppercase tracking-widest text-xs font-bold text-royal">Master data</p><h1 class="text-2xl font-extrabold mt-1">Kategori barang</h1><p class="text-slate-500 mt-1">Kelola pengelompokan perangkat elektronik.</p></div>@can('create',\App\Models\ElectronicCategory::class)<x-button :href="route('master.categories.create')">Tambah kategori</x-button>@endcan</div>
<x-master-filters :index-url="route('master.categories.index')" search-hint="Nama atau deskripsi" :sort-options="['name'=>'Nama','devices_count'=>'Jumlah barang','created_at'=>'Tanggal dibuat']">
<x-select name="usage" label="Penggunaan" :options="[''=>'Semua','used'=>'Digunakan','unused'=>'Belum digunakan']" :value="request('usage')"/>
</x-master-filters>
<p class="text-sm text-slate-500 mb-3">{{ $records->total() }} data ditemukan</p>
<x-table :headings="['Nama kategori','Deskripsi','Jumlah barang','Aksi']">
@forelse($records as $record)
<tr class="hover:bg-slate-50"><td class="px-4 py-3">{{ $record->name }}</td>
<td class="px-4 py-3">{{ \Illuminate\Support\Str::limit($record->description ?? "—",80) }}</td>
<td class="px-4 py-3">{{ $record->devices_count }}</td><td class="px-4 py-3"><x-master-actions :record="$record" resource="categories"/></td></tr>
@empty<tr><td colspan="4"><x-empty-state title="Data tidak ditemukan"/></td></tr>@endforelse
</x-table>
<x-pagination :paginator="$records"/>
@endsection

@extends(auth()->user()->hasRole('customer') ? 'layouts.customer' : 'layouts.internal')
@section('title','Barang elektronik')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6"><div><p class="uppercase tracking-widest text-xs font-bold text-royal">Master data</p><h1 class="text-2xl font-extrabold mt-1">Barang elektronik</h1><p class="text-slate-500 mt-1">Kelola perangkat dan identitas kepemilikan.</p></div>@can('create',\App\Models\ElectronicDevice::class)<x-button :href="route('master.devices.create')">Tambah barang elektronik</x-button>@endcan</div>
<x-master-filters :index-url="route('master.devices.index')" search-hint="Merek, model, seri, kategori" :sort-options="['brand'=>'Merek','model'=>'Model','created_at'=>'Tanggal dibuat']">
<x-select name="category_id" label="Kategori" :options="[''=>'Semua']+$categories" :value="request('category_id')"/>
@unless(auth()->user()->hasRole('customer'))<x-select name="customer_id" label="Pemilik" :options="[''=>'Semua']+$customers" :value="request('customer_id')"/>@endunless
</x-master-filters>
<p class="text-sm text-slate-500 mb-3">{{ $records->total() }} data ditemukan</p>
<x-table :headings="['Merek / model','Kategori','Nomor seri','Pemilik','Servis','Aksi']">
@forelse($records as $record)
<tr class="hover:bg-slate-50"><td class="px-4 py-3">{{ $record->brand }} {{ $record->model }}</td>
<td class="px-4 py-3">{{ $record->category->name }}</td>
<td class="px-4 py-3">{{ $record->serial_number ?: "—" }}</td>
<td class="px-4 py-3">{{ $record->customer->name }}</td>
<td class="px-4 py-3">{{ $record->orders_count }}</td><td class="px-4 py-3"><x-master-actions :record="$record" resource="devices"/></td></tr>
@empty<tr><td colspan="6"><x-empty-state title="Data tidak ditemukan"/></td></tr>@endforelse
</x-table>
<x-pagination :paginator="$records"/>
@endsection

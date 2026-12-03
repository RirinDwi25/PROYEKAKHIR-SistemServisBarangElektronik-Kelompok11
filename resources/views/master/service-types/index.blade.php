@extends(auth()->user()->hasRole('customer') ? 'layouts.customer' : 'layouts.internal')
@section('title','Jenis layanan')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6"><div><p class="uppercase tracking-widest text-xs font-bold text-royal">Master data</p><h1 class="text-2xl font-extrabold mt-1">Jenis layanan</h1><p class="text-slate-500 mt-1">Kelola tarif master dan ketersediaan layanan.</p></div>@can('create',\App\Models\ServiceType::class)<x-button :href="route('master.service-types.create')">Tambah jenis layanan</x-button>@endcan</div>
<x-master-filters :index-url="route('master.service-types.index')" search-hint="Nama layanan" :sort-options="['name'=>'Nama','price'=>'Harga','created_at'=>'Tanggal dibuat']">
<x-select name="active" label="Status" :options="[''=>'Semua',1=>'Aktif',0=>'Nonaktif']" :value="request('active')"/>
</x-master-filters>
<p class="text-sm text-slate-500 mb-3">{{ $records->total() }} data ditemukan</p>
<x-table :headings="['Nama layanan','Harga','Status','Rincian estimasi','Aksi']">
@forelse($records as $record)
<tr class="hover:bg-slate-50"><td class="px-4 py-3">{{ $record->name }}</td>
<td class="px-4 py-3">Rp {{ number_format((float)$record->price,2,",",".") }}</td>
<td class="px-4 py-3"><x-badge :tone="$record->is_active?'success':'danger'">{{ $record->is_active?'Aktif':'Nonaktif' }}</x-badge></td>
<td class="px-4 py-3">{{ $record->estimate_items_count }}</td><td class="px-4 py-3"><x-master-actions :record="$record" resource="service-types"/></td></tr>
@empty<tr><td colspan="5"><x-empty-state title="Data tidak ditemukan"/></td></tr>@endforelse
</x-table>
<x-pagination :paginator="$records"/>
@endsection

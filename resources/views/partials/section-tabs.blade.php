@php
    $tabs = [];
    if (request()->routeIs('orders.*', 'payments.*', 'spa.*') && auth()->user()?->hasAnyRole(['admin', 'staff'])) {
        $tabs = [
            ['label' => 'Daftar Transaksi Servis', 'href' => route('orders.index'), 'active' => request()->routeIs('orders.*', 'spa.*')],
            ['label' => 'Pembayaran & Invoice', 'href' => route('payments.index'), 'active' => request()->routeIs('payments.*')],
        ];
    } elseif (request()->routeIs('master.customers.*', 'master.devices.*', 'api-client.*') && auth()->user()?->hasAnyRole(['admin', 'staff'])) {
        $tabs = [
            ['label' => 'Data Pelanggan', 'href' => route('master.customers.index'), 'active' => request()->routeIs('master.customers.*')],
            ['label' => 'Perangkat Elektronik', 'href' => route('master.devices.index'), 'active' => request()->routeIs('master.devices.*', 'api-client.*')],
        ];
    } elseif (request()->routeIs('inventory.*', 'master.service-types.*', 'master.categories.*') && auth()->user()?->hasAnyRole(['admin', 'staff'])) {
        $tabs = [
            ['label' => 'Stok Spare Part', 'href' => route('inventory.parts.index'), 'active' => request()->routeIs('inventory.*')],
            ['label' => 'Jenis Layanan', 'href' => route('master.service-types.index'), 'active' => request()->routeIs('master.service-types.*')],
            ['label' => 'Kategori Barang', 'href' => route('master.categories.index'), 'active' => request()->routeIs('master.categories.*')],
        ];
    }
@endphp

@if($tabs)
    <div class="print:hidden mb-6 flex flex-wrap gap-2 border-b border-[#E2E8F0] pb-3">
        @foreach($tabs as $tab)
            <a href="{{ $tab['href'] }}" class="rounded-lg px-4 py-2 text-sm font-semibold transition {{ $tab['active'] ? 'bg-[#2563EB] text-white' : 'bg-[#FFFFFF] text-[#1E293B] border border-[#E2E8F0] hover:bg-slate-100' }}">
                {{ $tab['label'] }}
            </a>
        @endforeach
    </div>
@endif
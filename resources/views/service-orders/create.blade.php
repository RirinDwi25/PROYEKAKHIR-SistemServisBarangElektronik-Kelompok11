@extends(auth()->user()->hasRole('customer')?'layouts.customer':'layouts.internal')
@section('title', auth()->user()->hasRole('customer') ? 'Ambil Antrean Online' : 'Buat Transaksi Servis')
@section('content')
<div class="max-w-2xl">
    <a href="{{ auth()->user()->hasRole('customer') ? route('customer.dashboard') : route('orders.index') }}" class="text-[#2563EB] font-semibold text-sm hover:underline">
        ← Kembali
    </a>
    <h1 class="text-2xl font-extrabold text-[#1E293B] mt-3 mb-2">
        {{ auth()->user()->hasRole('customer') ? 'Ambil Antrean Servis Online' : (auth()->user()->hasRole('staff') ? 'Penerimaan Servis Langsung' : 'Pengajuan Servis') }}
    </h1>
    <p class="text-slate-500 mb-5">
        {{ auth()->user()->hasRole('customer')
            ? 'Pilih perangkat Anda dan jelaskan keluhan kerusakan untuk mendapatkan nomor antrean servis. Setelah diperiksa teknisi dan dikonfirmasi staff, Anda dapat mengecek estimasinya melalui ID Servis.'
            : (auth()->user()->hasRole('staff') ? 'Gunakan pelanggan dan perangkat yang telah dicatat dalam master data. Barang akan langsung berstatus diterima.' : 'Pilih perangkat milik Anda dan jelaskan keluhannya.') }}
    </p>
    <x-card>
        <x-form :action="route('orders.store')" class="space-y-5">
            <x-select name="device_id" label="Barang elektronik" :options="[''=>'Pilih perangkat']+$devices" required/>
            <x-textarea name="complaint" label="Keluhan kerusakan" required maxlength="3000"/>
            @if(!$devices)
                <x-alert type="danger">Tidak ada perangkat yang tersedia. Tambahkan data perangkat terlebih dahulu sebelum mengambil antrean.</x-alert>
            @endif
            <div class="flex flex-wrap gap-3">
                <x-button :disabled="!$devices">{{ auth()->user()->hasRole('customer') ? 'Daftar Antrean Online' : (auth()->user()->hasRole('staff') ? 'Buat Tiket & Terima Barang' : 'Kirim Pengajuan') }}</x-button>
                <x-button variant="secondary" :href="route('master.devices.create')">+ Tambah Perangkat</x-button>
                @if(auth()->user()->hasRole('staff'))
                    <x-button variant="secondary" :href="route('master.customers.create')">+ Tambah Pelanggan Walk-in</x-button>
                @endif
            </div>
        </x-form>
    </x-card>
</div>
@endsection
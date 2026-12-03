@extends('layouts.public')
@section('title','Beranda')
@section('content')
<section class="max-w-6xl mx-auto px-5 pt-8 pb-12">
    <div class="rounded-3xl bg-gradient-to-br from-[#0F172A] via-[#1E293B] to-[#0F172A] text-white p-8 md:p-14 shadow-lg grid lg:grid-cols-12 gap-10 items-center">
        <div class="lg:col-span-7">
            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 border border-white/15 px-3.5 py-1.5 text-xs font-bold uppercase tracking-widest text-blue-300 mb-5">
                <span class="h-2 w-2 rounded-full bg-[#2563EB]"></span>
                Sistem Informasi Servis Elektronik
            </span>
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold leading-tight tracking-tight">
                Servis lebih teratur.<br>
                <span class="text-blue-400">Proses lebih jelas.</span>
            </h1>
            <p class="mt-5 text-slate-300 leading-relaxed max-w-xl text-sm sm:text-base">
                ServiceHub memudahkan pelanggan mengambil antrean online dan memantau estimasi pengerjaan dari teknisi secara transparan dalam satu sistem terintegrasi.
            </p>
            <div class="mt-7 flex flex-wrap gap-3">
                @guest
                    <x-button :href="route('login')">Masuk / Ambil Antrean</x-button>
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-lg bg-white/10 border border-white/15 px-5 py-2.5 text-sm font-semibold text-white hover:bg-white/20 transition">Daftar Pelanggan</a>
                @else
                    <x-button :href="route('dashboard')">Buka Dashboard Saya</x-button>
                @endguest
                <a href="#kategori" class="inline-flex items-center justify-center rounded-lg px-4 py-2.5 text-sm font-semibold text-slate-300 hover:text-white transition">Lihat Kategori ↓</a>
            </div>
        </div>

        <div class="lg:col-span-5 bg-white/5 backdrop-blur border border-white/10 rounded-2xl p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-bold text-base text-white">Alur Pelayanan Servis</h2>
                <span class="text-xs text-slate-400">4 Tahap</span>
            </div>
            <div class="space-y-2.5">
                @foreach([
                    ['title' => 'Ambil Antrean & Penerimaan', 'desc' => 'Daftar online atau serahkan perangkat ke staff'],
                    ['title' => 'Diagnosis & Estimasi Teknisi', 'desc' => 'Pengecekan kerusakan & rincian biaya transparan'],
                    ['title' => 'Perbaikan Terjadwal', 'desc' => 'Pengerjaan dilakukan setelah estimasi disetujui'],
                    ['title' => 'Pembayaran & Penyerahan', 'desc' => 'Perangkat siap diambil setelah pelunasan'],
                ] as $step)
                    <div class="flex items-start gap-3.5 rounded-xl bg-white/5 border border-white/10 p-3.5">
                        <span class="grid place-items-center rounded-lg bg-[#2563EB] text-white font-bold text-xs h-7 w-7 shrink-0 mt-0.5">{{ $loop->iteration }}</span>
                        <div>
                            <p class="font-semibold text-sm text-white">{{ $step['title'] }}</p>
                            <p class="text-xs text-slate-400 mt-0.5">{{ $step['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section id="kategori" class="max-w-6xl mx-auto px-5 pb-16 scroll-mt-8">
    <div class="mb-6">
        <p class="text-xs font-bold uppercase tracking-widest text-[#2563EB]">Layanan Perangkat</p>
        <h2 class="font-extrabold text-2xl text-[#1E293B] mt-1">Kategori Perangkat Elektronik</h2>
        <p class="text-slate-500 text-sm mt-1">Jenis perangkat yang dapat ditangani oleh teknisi ServiceHub.</p>
    </div>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($categories as $category)
            <x-card class="hover:border-blue-300 hover:shadow-md transition-all duration-150">
                <div class="flex items-center gap-3 mb-2.5">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-blue-50 text-[#2563EB]">
                        <x-icon name="device" class="w-5 h-5"/>
                    </span>
                    <h3 class="font-bold text-[#1E293B] text-base">{{ $category->name }}</h3>
                </div>
                <p class="text-sm text-slate-500">{{ $category->description ?? 'Perangkat elektronik' }}</p>
            </x-card>
        @empty
            <x-card title="Belum ada kategori">Kategori perangkat belum tersedia.</x-card>
        @endforelse
    </div>
</section>
@endsection
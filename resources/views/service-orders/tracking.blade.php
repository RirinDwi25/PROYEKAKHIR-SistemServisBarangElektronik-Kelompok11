@extends('layouts.public')

@section('title', 'Tracking servis')

@section('content')
<div class="max-w-2xl mx-auto px-5 py-12 space-y-5">
    <div>
        <p class="text-royal uppercase tracking-widest font-bold text-xs">ServiceHub tracking</p>
        <h1 class="text-3xl font-extrabold mt-2">Lacak servis Anda</h1>
        <p class="text-slate-500 mt-2">Masukkan angka ID Servis untuk melihat status dan perkembangan perbaikan perangkat.</p>
    </div>

    <x-card>
        @if($error)
            <x-alert type="danger" class="mb-4">{{ $error }}</x-alert>
        @endif

        <x-form :action="route('tracking.lookup')" class="space-y-4">
            <x-input
                name="service_id"
                type="number"
                min="1"
                label="ID Servis"
                placeholder="Contoh: 1"
                :value="old('service_id', $result['id'] ?? '')"
                required
                autocomplete="off"
            />
            <x-button>Cari Estimasi / Status</x-button>
        </x-form>
    </x-card>

    @if($result)
        <x-card class="space-y-4">
            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 pb-4">
                <div>
                    <p class="text-xs font-semibold text-slate-500">
                        ID Servis #{{ $result['id'] }}
                        @if(!empty($result['ticket']))
                            · Tiket: {{ $result['ticket'] }}
                        @endif
                    </p>
                    <h2 class="text-xl font-bold mt-1">{{ $result['device'] }}</h2>
                </div>
                <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700">
                    {{ $result['status'] }}
                </span>
            </div>

            @if(!empty($result['diagnosis']))
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Hasil Diagnosa</p>
                    <p class="text-sm text-slate-700 mt-1 whitespace-pre-line">{{ $result['diagnosis'] }}</p>
                </div>
            @endif

            @if(!is_null($result['estimated_cost']))
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Estimasi Biaya</p>
                    <p class="text-base font-bold text-slate-900 mt-1">
                        Rp {{ number_format((float) $result['estimated_cost'], 0, ',', '.') }}
                    </p>
                </div>
            @endif

            @if(!empty($result['payment_status']))
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Status Pembayaran</p>
                    <p class="text-sm font-semibold text-slate-800 mt-1">{{ $result['payment_status'] }}</p>
                </div>
            @endif

            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Riwayat Status</p>
                <ol class="border-l-2 border-slate-200 ml-2 space-y-4">
                    @foreach($result['timeline'] as $event)
                        <li class="pl-4">
                            <p class="font-semibold text-slate-900">{{ $event['status'] }}</p>
                            <p class="text-xs text-slate-500">{{ $event['at'] }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </x-card>
    @endif

    <p class="text-sm text-slate-500">Informasi pribadi pelanggan tidak ditampilkan di halaman publik ini.</p>
</div>
@endsection
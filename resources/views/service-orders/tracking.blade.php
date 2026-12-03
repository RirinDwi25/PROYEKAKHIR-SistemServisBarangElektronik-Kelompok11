@extends('layouts.public')
@section('title','Tracking servis')
@section('content')
<div class="max-w-2xl mx-auto px-5 py-12 space-y-5"><div><p class="text-royal uppercase tracking-widest font-bold text-xs">ServiceHub tracking</p><h1 class="text-3xl font-extrabold mt-2">Lacak servis Anda</h1><p class="text-slate-500 mt-2">Masukkan nomor tiket dan kode tracking privat yang diberikan ketika pengajuan atau penerimaan barang.</p></div><x-card>
@if($error)<x-alert type="danger" class="mb-4">{{ $error }}</x-alert>@endif
<x-form :action="route('tracking.lookup')" class="space-y-4"><x-input name="ticket_number" label="Nomor tiket" required maxlength="80" autocomplete="off"/><div><label for="tracking_code" class="block text-sm font-semibold mb-1">Kode tracking privat</label><input id="tracking_code" name="tracking_code" type="password" required minlength="64" maxlength="64" autocomplete="off" class="w-full rounded-lg border-slate-300"/></div><x-button>Lacak servis</x-button></x-form></x-card>
@if($result)<x-card><p class="text-xs text-slate-500 break-all">{{ $result['ticket'] }}</p><h2 class="text-xl font-bold mt-2">{{ $result['status'] }}</h2><ol class="border-l-2 border-slate-200 ml-2 mt-5 space-y-4">@foreach($result['timeline'] as $event)<li class="pl-4"><p class="font-semibold">{{ $event['status'] }}</p><p class="text-xs text-slate-500">{{ $event['at'] }}</p></li>@endforeach</ol></x-card>@endif
<p class="text-sm text-slate-500">Jika kode hilang, hubungi staff atau masuk ke portal pelanggan untuk membuat kode baru. Informasi pribadi tidak ditampilkan di halaman ini.</p></div>
@endsection

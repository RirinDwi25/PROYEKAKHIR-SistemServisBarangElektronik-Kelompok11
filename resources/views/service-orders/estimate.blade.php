@extends('layouts.internal')
@section('title','Estimasi biaya')
@section('content')
<div class="max-w-4xl"><a href="{{ route('orders.show',$order) }}" class="text-royal font-semibold text-sm">Kembali ke detail servis</a><h1 class="text-2xl font-extrabold mt-3 mb-2">{{ $latest?'Revisi estimasi':'Estimasi biaya' }}</h1><p class="text-slate-500 mb-5 break-all">{{ $order->ticket_number }} · Versi {{ ($latest?->version??0)+1 }}</p><x-card><p class="text-sm text-slate-600 mb-4">Ajukan kebutuhan spare part melalui rincian estimasi. Harga berasal dari master aktif; komponen yang sudah dipakai mempertahankan snapshot sebelumnya. Semua versi baru memerlukan persetujuan ulang. Pengajuan tidak mereservasi atau mengurangi stok.</p>
<x-form :action="route('orders.estimate',$order)" class="space-y-4"><input type="hidden" name="expected_version" value="{{ $latest?->version??0 }}">
@php($previous=old('items',$rows))
@php($previous=is_array($previous)?$previous:$rows)
<details open data-estimate-rows><summary class="font-semibold cursor-pointer mb-3">Rincian jasa dan spare part (maksimal 20)</summary>
@for($i=0;$i<20;$i++)
<div data-estimate-row class="grid sm:grid-cols-[1fr_100px] gap-2 items-start mb-3"><div><label for="item-{{ $i }}" class="block text-xs text-slate-500 mb-1">Rincian {{ $i+1 }} (kosongkan jika tidak diperlukan)</label><select id="item-{{ $i }}" name="items[{{ $i }}][selection]" class="w-full rounded-lg border-slate-300 text-sm"><option value="">Tidak digunakan</option>@foreach($options as $value=>$text)<option value="{{ $value }}" @selected(is_array($previous[$i]??null) && ($previous[$i]['selection']??null)===$value)>{{ $text }}</option>@endforeach</select>@error('items.'.$i.'.selection')<p class="text-red-600 text-xs">{{ $message }}</p>@enderror</div><div><label for="qty-{{ $i }}" class="block text-xs text-slate-500 mb-1">Jumlah</label><input id="qty-{{ $i }}" name="items[{{ $i }}][quantity]" type="number" min="1" max="100" value="{{ is_array($previous[$i]??null) && is_scalar($previous[$i]['quantity']??1)?($previous[$i]['quantity']??1):1 }}" class="w-full rounded-lg border-slate-300 text-sm">@error('items.'.$i.'.quantity')<p class="text-red-600 text-xs">{{ $message }}</p>@enderror</div></div>
@endfor<button type="button" data-estimate-add class="hidden text-royal font-semibold text-sm">+ Tambah rincian</button></details>
<x-textarea name="notes" label="Catatan pengajuan / revisi" maxlength="1000"/>
@if(!$options)<x-alert type="danger">Belum ada master jasa atau spare part aktif.</x-alert>@endif
<x-button :disabled="!$options">Ajukan estimasi untuk persetujuan</x-button></x-form></x-card></div>
@endsection

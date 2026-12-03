@extends('layouts.public')
@section('title','Tentang')
@section('content')
<section class="max-w-6xl mx-auto px-5 py-16"><h1 class="font-extrabold text-4xl">Tentang ServiceHub</h1><p class="mt-4 text-slate-600 max-w-2xl leading-relaxed">ServiceHub membantu pelanggan mengajukan dan memantau servis barang elektronik, mulai dari penerimaan perangkat, diagnosis dan persetujuan biaya, hingga perbaikan, pembayaran dan penyerahan barang.</p><a href="{{ route('public.home') }}" class="inline-flex mt-6 text-royal font-semibold">Kembali ke beranda</a></section>
@endsection

@extends('layouts.public')
@section('title','Masuk')
@section('content')
<section class="max-w-md mx-auto px-5 py-12 md:py-16">
    <div class="overflow-hidden rounded-2xl border border-slate-200/90 bg-[#FFFFFF] shadow-md">
        <div class="bg-[#0F172A] px-7 py-6 text-white">
            <div class="flex items-center gap-3">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-[#2563EB] text-white shadow-sm">
                    <x-icon name="wrench" class="w-6 h-6"/>
                </span>
                <div>
                    <p class="uppercase tracking-widest text-[11px] text-blue-400 font-bold">ServiceHub Account</p>
                    <h1 class="text-xl font-extrabold mt-0.5">Selamat Datang Kembali</h1>
                </div>
            </div>
            <p class="text-xs text-slate-300 mt-3">Masuk untuk mengakses ruang kerja atau portal antrean pelanggan.</p>
        </div>

        <div class="p-7">
            <x-flash/>
            <x-form :action="route('login.store')" class="space-y-4">
                <x-input name="email" label="Email" type="email" required autocomplete="username"/>
                <x-input name="password" label="Password" type="password" required autocomplete="current-password"/>
                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input name="remember" type="checkbox" value="1" @checked(old('remember')) class="rounded border-slate-300 text-[#2563EB] focus:ring-[#2563EB]">
                    <span>Ingat saya</span>
                </label>
                <x-button class="w-full">Masuk ke Sistem</x-button>
            </x-form>
            <p class="mt-6 pt-5 border-t border-slate-100 text-center text-sm text-slate-600">
                Belum punya akun? <a class="text-[#2563EB] font-bold hover:underline" href="{{ route('register') }}">Daftar pelanggan</a>
            </p>
        </div>
    </div>
</section>
@endsection
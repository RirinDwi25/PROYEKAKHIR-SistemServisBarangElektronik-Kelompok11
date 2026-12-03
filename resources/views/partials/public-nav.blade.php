<header class="bg-navy text-white"><nav class="max-w-6xl mx-auto px-5 py-4 flex flex-wrap items-center justify-between gap-4" aria-label="Navigasi utama">
<a href="{{ route('public.home') }}" class="flex items-center gap-2 font-bold text-xl"><x-icon name="wrench" class="w-8 h-8 text-industrial"/>ServiceHub</a>
<div class="flex flex-wrap items-center gap-2 text-sm"><a href="{{ route('public.home') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('public.home') ? 'bg-royal' : 'hover:bg-slate-700' }}">Beranda</a><a href="{{ route('public.about') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('public.about') ? 'bg-royal' : 'hover:bg-slate-700' }}">Tentang</a>
<a href="{{ route('tracking.index') }}" class="px-3 py-2 rounded-lg hover:bg-slate-700">Tracking servis</a>
@guest<a href="{{ route('login') }}" class="px-3 py-2 rounded-lg hover:bg-slate-700">Masuk</a><x-button :href="route('register')">Daftar</x-button>@else<x-button :href="route('dashboard')">Dashboard</x-button><x-form :action="route('logout')"><button class="px-3 py-2 rounded-lg hover:bg-slate-700">Keluar</button></x-form>@endguest</div>
</nav></header>

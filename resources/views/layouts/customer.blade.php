<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title','Portal Pelanggan') | ServiceHub</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-[#E4EAF2] font-sans text-[#1E293B] antialiased min-h-screen flex flex-col">
    <header class="bg-gradient-to-r from-[#090E1A] via-[#0F172A] to-[#162036] text-white border-b border-white/10 shadow-md sticky top-0 z-20">
        <nav class="max-w-5xl mx-auto flex flex-wrap items-center justify-between gap-3 px-5 py-4" aria-label="Menu pelanggan">
            <a href="{{ route('customer.dashboard') }}" class="flex items-center gap-2.5 text-xl font-extrabold tracking-tight">
                <span class="grid h-8 w-8 place-items-center rounded-lg bg-gradient-to-br from-[#2563EB] to-[#4F46E5] text-white">
                    <x-icon name="wrench" class="w-4 h-4"/>
                </span>
                <span>Service<span class="text-blue-400">Hub</span></span>
            </a>
            <div class="flex flex-wrap items-center gap-4 text-sm">
                @foreach(\App\Support\WorkspaceNavigation::forUser(auth()->user(), request()) as $item)
                    <a class="{{ $item['active'] ? 'font-bold text-white underline decoration-blue-400 decoration-2 underline-offset-8' : 'text-slate-300 hover:text-white' }}" href="{{ $item['href'] }}" data-nav-key="{{ $item['key'] }}" @if($item['active']) aria-current="page" @endif>{{ $item['label'] }}</a>
                @endforeach
                <x-form :action="route('logout')"><x-button>Keluar</x-button></x-form>
            </div>
        </nav>
    </header>
    <main class="max-w-5xl w-full mx-auto px-5 py-8 flex-1">
        <x-flash/>
        @yield('content')
    </main>
</body>
</html>
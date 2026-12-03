<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title','Portal pelanggan') | ServiceHub</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap">
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-canvas font-sans text-slate-900 antialiased min-h-screen">
    <header class="bg-navy text-white">
        <nav class="max-w-6xl mx-auto flex flex-wrap items-center justify-between gap-3 px-5 py-4" aria-label="Menu pelanggan">
            <a href="{{ route('public.home') }}" class="flex items-center gap-2 text-xl font-bold"><x-icon name="wrench" class="text-industrial w-7 h-7"/>ServiceHub</a>
            <div class="flex flex-wrap items-center gap-3 text-sm">
                @foreach(\App\Support\WorkspaceNavigation::forUser(auth()->user(), request()) as $item)
                    <a class="{{ $item['active'] ? 'font-bold underline' : 'hover:underline' }}" href="{{ $item['href'] }}" data-nav-key="{{ $item['key'] }}" @if($item['active']) aria-current="page" @endif>{{ $item['label'] }}</a>
                @endforeach
                <x-form :action="route('logout')"><x-button>Keluar</x-button></x-form>
            </div>
        </nav>
    </header>
    <main class="max-w-6xl mx-auto px-5 py-8"><x-flash/>@yield('content')</main>
</body>
</html>

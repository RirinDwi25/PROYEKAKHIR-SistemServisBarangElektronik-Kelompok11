<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title','Dashboard') | ServiceHub</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-[#E4EAF2] font-sans text-[#1E293B] antialiased">
    <div class="min-h-screen md:flex">
        @include('partials.sidebar')
        <button type="button" data-sidebar-overlay aria-label="Tutup menu" class="hidden fixed inset-0 bg-[#0F172A]/60 backdrop-blur-xs z-30 md:hidden"></button>
        <div class="min-w-0 flex-1 flex flex-col">
            @include('partials.topbar')
            <main class="p-4 md:p-8 max-w-7xl w-full mx-auto">
                @include('partials.section-tabs')
                <x-flash/>
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
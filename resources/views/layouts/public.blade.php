<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'ServiceHub') | ServiceHub</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap">
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="bg-canvas text-slate-900 font-sans antialiased min-h-screen flex flex-col">
    @include('partials.public-nav')
    <main class="flex-1">@yield('content')</main>
    <footer class="border-t border-slate-200 bg-white">
        <div class="max-w-6xl mx-auto px-5 py-6 flex flex-wrap justify-between gap-3 text-sm text-slate-500"><span>coomingsoon</span><span>diisi ap yh enih</span></div>
    </footer>
</body>

</html>
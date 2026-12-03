<!doctype html>
<html lang="id">
<head>
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">
 <meta name="csrf-token" content="{{ csrf_token() }}">
 <title>ServiceHub</title>
 <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap">
 @vite(['resources/css/app.css','resources/js/inertia.js'])
 @inertiaHead
</head>
<body class="bg-canvas font-sans text-slate-900 antialiased">
 @inertia
 <noscript>Aktifkan JavaScript untuk menggunakan halaman ini. <a href="{{ route('orders.index') }}">Buka daftar transaksi</a>.</noscript>
</body>
</html>

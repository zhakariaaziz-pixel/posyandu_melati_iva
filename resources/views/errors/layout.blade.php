<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('code') — @yield('title') | PELITA</title>
    <link rel="icon" type="image/png" href="{{ asset('icons/pelita-192.png') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="min-h-screen bg-[#F4F7F6] flex items-center justify-center p-4 text-slate-800">
    <div class="card max-w-md w-full p-8 text-center shadow-lg">
        <div class="flex justify-center mb-5">
            <img src="{{ asset('icons/pelita-logo.jpg') }}" alt="Logo PELITA" class="w-16 h-16 rounded-full bg-white p-1 border border-slate-200 object-contain">
        </div>
        <div class="text-5xl font-extrabold text-melati-700 tracking-tight mb-2">@yield('code')</div>
        <h1 class="text-lg font-bold text-slate-900 mb-2">@yield('title')</h1>
        <p class="text-sm text-slate-600 leading-relaxed mb-6">@yield('message')</p>
        <div class="flex flex-wrap items-center justify-center gap-2">
            @auth
                <a href="{{ route('dashboard') }}" class="btn-primary">Kembali ke Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn-primary">Ke Halaman Login</a>
            @endauth
            <button type="button" onclick="window.history.back()" class="btn-secondary">Halaman Sebelumnya</button>
        </div>
        <div class="mt-6 pt-4 border-t border-slate-100 text-[11px] text-slate-400">
            PELITA — Pelayanan Terpadu Posyandu Melati IV A
        </div>
    </div>
</body>
</html>

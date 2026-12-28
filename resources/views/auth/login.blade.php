<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — PELITA (Posyandu Melati IV A)</title>
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="icon" type="image/png" href="{{ asset('icons/pelita-192.png') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="min-h-screen bg-[#F4F7F6] flex items-center justify-center p-4">
    <div class="w-full max-w-4xl grid md:grid-cols-5 bg-white rounded-2xl border border-slate-200 shadow-lg overflow-hidden">
        <div class="md:col-span-2 bg-melati-900 text-white p-8 flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-3 mb-6">
                    <img src="{{ asset('icons/pelita-logo.jpg') }}" alt="Logo PELITA" class="w-12 h-12 rounded-full bg-white p-0.5 object-contain shrink-0">
                    <div>
                        <div class="font-bold text-lg tracking-wide leading-tight">PELITA</div>
                        <div class="text-xs text-melati-200 leading-snug">Pelayanan Terpadu Posyandu Melati IV A</div>
                    </div>
                </div>
                <p class="text-sm text-slate-200 leading-relaxed mb-6">
                    Kelola pendataan peserta, pemeriksaan berkala, pelayanan kesehatan, kegiatan bulanan, serta laporan terpadu dalam satu sistem yang aman.
                </p>
                <div class="space-y-2 text-xs text-melati-100">
                    <div class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-amberwarm-500"></span> Kategori: Bayi, Balita, Ibu Hamil &amp; Lansia</div>
                    <div class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-amberwarm-500"></span> Riwayat pemeriksaan tersimpan permanen</div>
                    <div class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-amberwarm-500"></span> Mendukung mode offline sementara (PWA)</div>
                </div>
            </div>
            <div class="mt-8 pt-4 border-t border-white/10 text-[11px] text-melati-200">
                Server Lokal XAMPP · MySQL · Laravel
            </div>
        </div>

        <div class="md:col-span-3 p-8 md:p-10 flex flex-col justify-center">
            <h1 class="text-xl font-bold text-slate-900 mb-1">Masuk ke Akun Anda</h1>
            <p class="text-sm text-slate-500 mb-6">Gunakan akun Admin atau Kader Posyandu masing-masing.</p>

            @if (session('sukses'))
                <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 px-3.5 py-2.5 text-xs text-emerald-800">{{ session('sukses') }}</div>
            @endif
            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-rose-50 border border-rose-200 px-3.5 py-2.5 text-xs text-rose-800">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="label-field" for="username">Username</label>
                    <input id="username" name="username" type="text" value="{{ old('username') }}" required autofocus class="input-field" placeholder="Masukkan username">
                </div>
                <div>
                    <label class="label-field" for="password">Password</label>
                    <input id="password" name="password" type="password" required class="input-field" placeholder="Masukkan password">
                </div>
                <label class="flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-melati-700 focus:ring-melati-500">
                    Ingat sesi di perangkat ini
                </label>
                <button type="submit" class="btn-primary w-full py-2.5">Masuk</button>
            </form>

            @if (app()->isLocal())
                <div class="mt-6 rounded-xl bg-amberwarm-50 border border-amberwarm-100 p-3.5 text-[11px] text-slate-700">
                    <div class="font-semibold text-amberwarm-600 mb-1">Akun Demo / Pengujian (hanya tampil di mode lokal):</div>
                    <div>Admin: <code class="font-mono bg-white px-1 rounded">admin</code> / <code class="font-mono bg-white px-1 rounded">admin12345</code></div>
                    <div>Kader: <code class="font-mono bg-white px-1 rounded">kader1</code> / <code class="font-mono bg-white px-1 rounded">kader12345</code></div>
                </div>
            @endif
        </div>
    </div>
</body>
</html>

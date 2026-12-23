@extends('layouts.app')
@section('title', 'Log Sinkronisasi')
@section('header', 'Log Sinkronisasi Offline')
@section('subheader', 'Pantau transaksi dari perangkat PWA (pending, synced, failed, conflict)')

@section('content')
<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-xs">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 text-left">
                <tr><th class="px-4 py-3">Sync ID</th><th class="px-4 py-3">Perangkat / User</th><th class="px-4 py-3">Tabel</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Pesan</th><th class="px-4 py-3">Waktu Sync</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($items as $it)
                    <tr>
                        <td class="px-4 py-2.5 font-mono text-[10px]">{{ $it->sync_id }}</td>
                        <td class="px-4 py-2.5">{{ $it->perangkat_id }} <div class="text-[10px] text-slate-500">{{ $it->pengguna?->username }}</div></td>
                        <td class="px-4 py-2.5 font-mono">{{ $it->nama_tabel }} ({{ $it->operasi }})</td>
                        <td class="px-4 py-2.5"><span class="badge {{ $it->status_sinkronisasi === 'synced' ? 'bg-emerald-50 text-emerald-700' : 'bg-amberwarm-50 text-amberwarm-600' }}">{{ $it->status_sinkronisasi }}</span></td>
                        <td class="px-4 py-2.5 text-slate-600">{{ $it->pesan_error ?: '-' }}</td>
                        <td class="px-4 py-2.5 whitespace-nowrap">{{ $it->waktu_sinkron?->format('d/m/Y H:i') ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-slate-400">Belum ada log sinkronisasi offline.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-4 py-3 border-t border-slate-100">{{ $items->links() }}</div>
</div>
@endsection

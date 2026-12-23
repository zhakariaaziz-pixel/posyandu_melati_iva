@extends('layouts.app')
@section('title', 'Audit Aktivitas')
@section('header', 'Audit Log Aktivitas')
@section('subheader', 'Rekam jejak seluruh login dan perubahan data penting')

@section('content')
<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-xs">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 text-left">
                <tr><th class="px-4 py-3">Waktu</th><th class="px-4 py-3">Pengguna</th><th class="px-4 py-3">Aksi</th><th class="px-4 py-3">Tabel / ID</th><th class="px-4 py-3">IP</th><th class="px-4 py-3">Data Baru</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($logs as $log)
                    <tr>
                        <td class="px-4 py-2.5 whitespace-nowrap">{{ $log->waktu_aksi->format('d/m/Y H:i:s') }}</td>
                        <td class="px-4 py-2.5 font-medium">{{ $log->pengguna?->username ?? 'Sistem' }}</td>
                        <td class="px-4 py-2.5"><span class="badge bg-melati-50 text-melati-700">{{ $log->aksi }}</span></td>
                        <td class="px-4 py-2.5 font-mono">{{ $log->nama_tabel }} #{{ $log->id_rekaman }}</td>
                        <td class="px-4 py-2.5 font-mono text-slate-500">{{ $log->alamat_ip }}</td>
                        <td class="px-4 py-2.5 max-w-xs truncate font-mono text-[10px] text-slate-600">{{ $log->data_baru ?: '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-slate-400">Belum ada aktivitas tercatat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-4 py-3 border-t border-slate-100">{{ $logs->links() }}</div>
</div>
@endsection

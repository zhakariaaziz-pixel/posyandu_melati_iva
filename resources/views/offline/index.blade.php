@extends('layouts.app')
@section('title', 'Mode Offline (PWA)')
@section('header', 'Mode Offline Sementara & Sinkronisasi')
@section('subheader', 'Simpan kunjungan sementara di IndexedDB saat terputus dari server lokal')

@section('content')
<div class="grid md:grid-cols-2 gap-4 mb-6">
    <div class="card p-4 text-xs text-slate-700 leading-relaxed">
        <div class="font-bold text-slate-900 mb-1">Skenario 1: Internet mati, Wi-Fi LAN lokal aktif</div>
        Jika HP/laptop kader terhubung ke router Wi-Fi lokal yang sama dengan komputer XAMPP, aplikasi tetap bisa diakses <strong>langsung secara real-time</strong> lewat IP lokal server tanpa perlu antrean offline.
    </div>
    <div class="card p-4 text-xs text-slate-700 leading-relaxed">
        <div class="font-bold text-slate-900 mb-1">Skenario 2: Terputus total dari server (Kunjungan Rumah)</div>
        Gunakan formulir di bawah untuk menyimpan kunjungan ke <strong>IndexedDB</strong> dengan UUID unik (<code>sync_id</code>). Saat kembali terhubung, tekan <strong>Sinkronkan Sekarang</strong> untuk mengirim ke MySQL tanpa duplikasi.
    </div>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <div class="card p-5">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-sm font-bold text-slate-900">1. Input Kunjungan Offline</h2>
            <button type="button" onclick="unduhMaster()" class="text-[11px] font-semibold text-melati-700 hover:underline">Perbarui Cache Peserta</button>
        </div>
        <div id="masterInfo" class="text-[11px] text-slate-500 mb-3">Memuat cache lokal...</div>

        <form id="offlineForm" onsubmit="simpanOffline(event)" class="space-y-3">
            <div>
                <label class="label-field">Peserta (dari cache lokal) *</label>
                <select id="offPeserta" required class="input-field"><option value="">-- Unduh cache dulu --</option></select>
            </div>
            <div><label class="label-field">Tanggal Kunjungan *</label><input type="date" id="offTgl" required value="{{ now()->toDateString() }}" class="input-field"></div>
            <div class="grid grid-cols-2 gap-2">
                <div><label class="label-field">Berat Badan (kg)</label><input type="number" step="0.01" id="offBb" class="input-field"></div>
                <div><label class="label-field">PB/TB (cm)</label><input type="number" step="0.01" id="offTb" class="input-field"></div>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div><label class="label-field">TD Sistolik (Lansia)</label><input type="number" id="offTds" class="input-field"></div>
                <div><label class="label-field">TD Diastolik (Lansia)</label><input type="number" id="offTdd" class="input-field"></div>
            </div>
            <div><label class="label-field">Keluhan / Catatan</label><textarea id="offCatatan" rows="2" class="input-field"></textarea></div>
            <button type="submit" class="btn-primary w-full">Simpan ke Antrean Offline</button>
        </form>
        <div id="offlineMsg" class="mt-3 text-xs hidden"></div>
    </div>

    <div class="card p-5 lg:col-span-2">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <div>
                <h2 class="text-sm font-bold text-slate-900">2. Antrean Lokal (IndexedDB)</h2>
                <p class="text-xs text-slate-500">Status: <code>pending</code>, <code>synced</code>, atau <code>failed</code></p>
            </div>
            <button type="button" onclick="sinkronSekarang()" class="btn-primary">Sinkronkan Sekarang</button>
        </div>

        <div id="syncMsg" class="mb-3 text-xs hidden rounded-lg px-3 py-2"></div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 text-left">
                    <tr><th class="px-3 py-2.5">Sync UUID</th><th class="px-3 py-2.5">Data</th><th class="px-3 py-2.5">Status</th><th class="px-3 py-2.5">Keterangan</th><th class="px-3 py-2.5"></th></tr>
                </thead>
                <tbody id="queueBody" class="divide-y divide-slate-100">
                    <tr><td colspan="5" class="py-8 text-center text-slate-400">Memuat antrean...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';

async function loadMasterDropdown() {
    const snap = await MelatiOffline.getMaster();
    const sel = document.getElementById('offPeserta');
    const info = document.getElementById('masterInfo');
    if (!snap || !snap.data?.peserta?.length) {
        info.textContent = 'Cache lokal belum tersedia. Klik "Perbarui Cache Peserta" saat online.';
        return;
    }
    info.textContent = `Cache tersedia: ${snap.data.peserta.length} peserta (${new Date(snap.saved_at).toLocaleString('id-ID')})`;
    sel.innerHTML = '<option value="">-- Pilih Peserta --</option>' +
        snap.data.peserta.map(p => `<option value="${p.id_peserta}">${p.nomor_identitas_peserta} — ${p.nama_lengkap}</option>`).join('');
}

async function unduhMaster() {
    try {
        await MelatiOffline.refreshMasterFromServer();
        await loadMasterDropdown();
        showMsg('syncMsg', 'Cache peserta berhasil diperbarui untuk penggunaan offline.', true);
    } catch (e) {
        showMsg('syncMsg', 'Gagal mengunduh cache: ' + e.message, false);
    }
}

async function simpanOffline(e) {
    e.preventDefault();
    const idPeserta = document.getElementById('offPeserta').value;
    const namaPeserta = document.getElementById('offPeserta').selectedOptions[0]?.text || '';
    if (!idPeserta) return;

    await MelatiOffline.enqueue({
        tipe: 'kunjungan',
        payload: {
            id_peserta: parseInt(idPeserta, 10),
            nama_label: namaPeserta,
            tanggal_kunjungan: document.getElementById('offTgl').value,
            tempat_layanan: 'kunjungan_rumah',
            berat_badan_kg: document.getElementById('offBb').value || null,
            panjang_tinggi_badan_cm: document.getElementById('offTb').value || null,
            tinggi_badan_cm: document.getElementById('offTb').value || null,
            td_sistolik: document.getElementById('offTds').value || null,
            td_diastolik: document.getElementById('offTdd').value || null,
            catatan_kunjungan: document.getElementById('offCatatan').value || '',
        }
    });
    document.getElementById('offlineForm').reset();
    document.getElementById('offTgl').value = new Date().toISOString().slice(0, 10);
    showMsg('offlineMsg', 'Disimpan ke IndexedDB lokal (status: pending).', true);
    renderQueue();
}

async function renderQueue() {
    const items = await MelatiOffline.listQueue();
    const body = document.getElementById('queueBody');
    if (!items.length) {
        body.innerHTML = '<tr><td colspan="5" class="py-8 text-center text-slate-400">Belum ada antrean offline di perangkat ini.</td></tr>';
        return;
    }
    body.innerHTML = items.map(i => {
        const badgeCls = i.status === 'synced' ? 'bg-emerald-50 text-emerald-700' : (i.status === 'failed' ? 'bg-rose-50 text-rose-700' : 'bg-amberwarm-50 text-amberwarm-600');
        return `<tr>
            <td class="px-3 py-2.5 font-mono text-[10px] text-slate-500">${i.sync_id.slice(0, 13)}...</td>
            <td class="px-3 py-2.5"><strong>${i.payload.nama_label || 'Peserta #'+i.payload.id_peserta}</strong><div class="text-[10px] text-slate-500">${i.payload.tanggal_kunjungan} · BB: ${i.payload.berat_badan_kg || '-'}</div></td>
            <td class="px-3 py-2.5"><span class="badge ${badgeCls}">${i.status}</span></td>
            <td class="px-3 py-2.5 text-[11px] text-slate-600">${i.message || '-'}</td>
            <td class="px-3 py-2.5 text-right"><button type="button" onclick="hapusItem('${i.sync_id}')" class="text-rose-600 hover:underline">Hapus</button></td>
        </tr>`;
    }).join('');
}

async function hapusItem(id) {
    if (!confirm('Hapus item ini dari antrean lokal perangkat?')) return;
    await MelatiOffline.removeQueueItem(id);
    renderQueue();
}

async function sinkronSekarang() {
    try {
        const res = await MelatiOffline.syncQueueToServer(csrf);
        showMsg('syncMsg', `Sinkronisasi selesai: ${res.synced} berhasil, ${res.failed} gagal dari ${res.total} antrean.`, res.failed === 0);
        renderQueue();
    } catch (e) {
        showMsg('syncMsg', 'Sinkronisasi gagal: ' + e.message, false);
    }
}

function showMsg(id, text, ok) {
    const el = document.getElementById(id);
    el.className = 'mt-3 text-xs rounded-lg px-3 py-2 ' + (ok ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-rose-50 text-rose-800 border border-rose-200');
    el.textContent = text;
}

loadMasterDropdown().then(() => {
    if (navigator.onLine) unduhMaster().catch(() => {});
});
renderQueue();
</script>
@endpush

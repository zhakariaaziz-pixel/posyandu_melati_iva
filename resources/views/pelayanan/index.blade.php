@extends('layouts.app')
@section('title', 'Manajemen Pelayanan')
@section('header', 'Pelayanan Kesehatan')
@section('subheader', 'Kelola imunisasi, Vitamin A, PMT, penyuluhan, dan tindak lanjut rujukan')

@section('content')
@php
    $tabs = [
        'imunisasi' => 'Imunisasi',
        'vitamin' => 'Vitamin A',
        'pmt' => 'PMT',
        'penyuluhan' => 'Penyuluhan',
        'rujukan' => 'Rujukan',
    ];
@endphp

<div class="flex flex-wrap gap-2 mb-5">
    @foreach ($tabs as $key => $label)
        <a href="{{ route('pelayanan.index', ['tab' => $key]) }}"
           class="px-4 py-2 rounded-lg text-sm font-medium transition {{ $tab === $key ? 'bg-melati-700 text-white' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }}">
            {{ $label }}
        </a>
    @endforeach
</div>

@if ($tab === 'imunisasi')
    <div class="grid lg:grid-cols-3 gap-6">
        <div class="card p-5">
            <h2 class="text-sm font-bold text-slate-900 mb-3">+ Catat Imunisasi</h2>
            <form method="POST" action="{{ route('pelayanan.imunisasi.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="label-field">Kunjungan *</label>
                    <select name="id_kunjungan" required class="input-field">
                        <option value="">-- Pilih Kunjungan --</option>
                        @foreach($kunjunganList as $kj)
                            <option value="{{ $kj->id_kunjungan }}">{{ $kj->tanggal_kunjungan->format('d/m/Y') }} — {{ $kj->peserta->nama_lengkap }} ({{ $kj->kategori->nama_kategori }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label-field">Jenis Imunisasi *</label>
                    <select name="id_jenis_imunisasi" required class="input-field">
                        @foreach($jenisImunisasiList as $ji)
                            <option value="{{ $ji->id_jenis_imunisasi }}">{{ $ji->nama_imunisasi }} ({{ $ji->usia_anjuran_bulan }} bln)</option>
                        @endforeach
                    </select>
                </div>
                <div><label class="label-field">Tanggal *</label><input type="date" name="tanggal_imunisasi" required value="{{ now()->toDateString() }}" class="input-field"></div>
                <div>
                    <label class="label-field">Status</label>
                    <select name="status_kelengkapan" class="input-field">
                        <option value="diberikan">Diberikan</option>
                        <option value="lengkap">Lengkap</option>
                        <option value="belum_lengkap">Belum Lengkap</option>
                    </select>
                </div>
                <div><label class="label-field">Nama Petugas</label><input type="text" name="nama_petugas" class="input-field"></div>
                <div><label class="label-field">Catatan</label><input type="text" name="catatan" class="input-field"></div>
                <button type="submit" class="btn-primary w-full">Simpan Imunisasi</button>
            </form>
        </div>
        <div class="card overflow-hidden lg:col-span-2">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200 text-xs text-slate-600 text-left">
                        <tr><th class="px-4 py-3">Tanggal</th><th class="px-4 py-3">Peserta</th><th class="px-4 py-3">Imunisasi</th><th class="px-4 py-3">Status</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($imunisasi as $r)
                            <tr>
                                <td class="px-4 py-2.5 text-xs whitespace-nowrap">{{ $r->tanggal_imunisasi->format('d/m/Y') }}</td>
                                <td class="px-4 py-2.5 font-medium text-slate-800">{{ $r->kunjungan->peserta->nama_lengkap }}</td>
                                <td class="px-4 py-2.5 text-xs">{{ $r->jenisImunisasi->nama_imunisasi }}</td>
                                <td class="px-4 py-2.5"><span class="badge bg-sky-50 text-sky-700">{{ ucfirst(str_replace('_', ' ', $r->status_kelengkapan)) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-8 text-center text-xs text-slate-400">Belum ada catatan imunisasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-slate-100">{{ $imunisasi->appends(['tab'=>'imunisasi'])->links() }}</div>
        </div>
    </div>
@endif

@if ($tab === 'vitamin')
    <div class="grid lg:grid-cols-3 gap-6">
        <div class="card p-5">
            <h2 class="text-sm font-bold text-slate-900 mb-3">+ Catat Vitamin A</h2>
            <form method="POST" action="{{ route('pelayanan.vitamin.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="label-field">Kunjungan *</label>
                    <select name="id_kunjungan" required class="input-field">
                        <option value="">-- Pilih Kunjungan --</option>
                        @foreach($kunjunganList as $kj)
                            <option value="{{ $kj->id_kunjungan }}">{{ $kj->tanggal_kunjungan->format('d/m/Y') }} — {{ $kj->peserta->nama_lengkap }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label-field">Jenis Vitamin *</label>
                    <select name="jenis_vitamin" required class="input-field">
                        <option value="vitamin_a_biru">Vitamin A Biru (6–11 bln)</option>
                        <option value="vitamin_a_merah">Vitamin A Merah (12–59 bln)</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>
                <div><label class="label-field">Dosis</label><input type="text" name="dosis" class="input-field" placeholder="Contoh: 200.000 IU"></div>
                <div><label class="label-field">Tanggal *</label><input type="date" name="tanggal_pemberian" required value="{{ now()->toDateString() }}" class="input-field"></div>
                <div><label class="label-field">Catatan</label><input type="text" name="catatan" class="input-field"></div>
                <button type="submit" class="btn-primary w-full">Simpan Vitamin</button>
            </form>
        </div>
        <div class="card overflow-hidden lg:col-span-2">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200 text-xs text-slate-600 text-left">
                        <tr><th class="px-4 py-3">Tanggal</th><th class="px-4 py-3">Peserta</th><th class="px-4 py-3">Jenis</th><th class="px-4 py-3">Dosis</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($vitamin as $r)
                            <tr>
                                <td class="px-4 py-2.5 text-xs whitespace-nowrap">{{ $r->tanggal_pemberian->format('d/m/Y') }}</td>
                                <td class="px-4 py-2.5 font-medium">{{ $r->kunjungan->peserta->nama_lengkap }}</td>
                                <td class="px-4 py-2.5 text-xs">{{ ucfirst(str_replace('_', ' ', $r->jenis_vitamin)) }}</td>
                                <td class="px-4 py-2.5 text-xs">{{ $r->dosis ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-8 text-center text-xs text-slate-400">Belum ada catatan pemberian vitamin.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-slate-100">{{ $vitamin->appends(['tab'=>'vitamin'])->links() }}</div>
        </div>
    </div>
@endif

@if ($tab === 'pmt')
    <div class="grid lg:grid-cols-3 gap-6">
        <div class="card p-5">
            <h2 class="text-sm font-bold text-slate-900 mb-3">+ Catat Pemberian PMT</h2>
            <form method="POST" action="{{ route('pelayanan.pmt.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="label-field">Kunjungan Individu (opsional)</label>
                    <select name="id_kunjungan" class="input-field">
                        <option value="">Rekap kegiatan umum</option>
                        @foreach($kunjunganList as $kj)
                            <option value="{{ $kj->id_kunjungan }}">{{ $kj->tanggal_kunjungan->format('d/m/Y') }} — {{ $kj->peserta->nama_lengkap }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label-field">Jadwal Kegiatan (opsional)</label>
                    <select name="id_jadwal" class="input-field">
                        <option value="">-- Pilih Jadwal --</option>
                        @foreach($jadwalList as $j)
                            <option value="{{ $j->id_jadwal }}">{{ $j->tanggal_kegiatan->format('d/m/Y') }} — {{ $j->nama_acara }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label-field">Jenis PMT *</label>
                    <select name="jenis_pmt" class="input-field">
                        <option value="penyuluhan">PMT Penyuluhan</option>
                        <option value="pemulihan_pangan_lokal">PMT Pemulihan Pangan Lokal</option>
                    </select>
                </div>
                <div><label class="label-field">Nama Menu *</label><input type="text" name="nama_menu_pmt" required class="input-field" placeholder="Contoh: Bubur kacang hijau"></div>
                <div class="grid grid-cols-2 gap-2">
                    <div><label class="label-field">Jumlah Porsi</label><input type="number" step="0.5" name="jumlah_porsi" value="1" class="input-field"></div>
                    <div><label class="label-field">Patuh Konsumsi</label><select name="patuh_konsumsi" class="input-field"><option value="">--</option><option value="ya">Ya</option><option value="tidak">Tidak</option></select></div>
                </div>
                <div><label class="label-field">Tanggal *</label><input type="date" name="tanggal_pemberian" required value="{{ now()->toDateString() }}" class="input-field"></div>
                <button type="submit" class="btn-primary w-full">Simpan PMT</button>
            </form>
        </div>
        <div class="card overflow-hidden lg:col-span-2">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200 text-xs text-slate-600 text-left">
                        <tr><th class="px-4 py-3">Tanggal</th><th class="px-4 py-3">Penerima / Kegiatan</th><th class="px-4 py-3">Menu PMT</th><th class="px-4 py-3">Porsi</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($pmt as $r)
                            <tr>
                                <td class="px-4 py-2.5 text-xs whitespace-nowrap">{{ $r->tanggal_pemberian->format('d/m/Y') }}</td>
                                <td class="px-4 py-2.5 text-xs">{{ $r->kunjungan?->peserta?->nama_lengkap ?? $r->jadwal?->nama_acara ?? 'Umum' }}</td>
                                <td class="px-4 py-2.5 font-medium text-xs">{{ $r->nama_menu_pmt }}</td>
                                <td class="px-4 py-2.5 text-xs">{{ $r->jumlah_porsi }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-8 text-center text-xs text-slate-400">Belum ada catatan PMT.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-slate-100">{{ $pmt->appends(['tab'=>'pmt'])->links() }}</div>
        </div>
    </div>
@endif

@if ($tab === 'penyuluhan')
    <div class="grid lg:grid-cols-3 gap-6">
        <div class="card p-5">
            <h2 class="text-sm font-bold text-slate-900 mb-3">+ Catat Penyuluhan</h2>
            <form method="POST" action="{{ route('pelayanan.penyuluhan.store') }}" class="space-y-3">
                @csrf
                <div><label class="label-field">Topik Penyuluhan *</label><input type="text" name="topik_penyuluhan" required class="input-field"></div>
                <div>
                    <label class="label-field">Jadwal Kegiatan (opsional)</label>
                    <select name="id_jadwal" class="input-field">
                        <option value="">-- Pilih --</option>
                        @foreach($jadwalList as $j)
                            <option value="{{ $j->id_jadwal }}">{{ $j->tanggal_kegiatan->format('d/m/Y') }} — {{ $j->nama_acara }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label-field">Kunjungan Individu (opsional)</label>
                    <select name="id_kunjungan" class="input-field">
                        <option value="">Penyuluhan kelompok</option>
                        @foreach($kunjunganList as $kj)
                            <option value="{{ $kj->id_kunjungan }}">{{ $kj->tanggal_kunjungan->format('d/m/Y') }} — {{ $kj->peserta->nama_lengkap }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label-field">Kader Pemberi</label>
                    <select name="id_kader_pemberi" class="input-field">
                        <option value="">-- Pilih Kader --</option>
                        @foreach($kaderList as $kd)<option value="{{ $kd->id_kader }}">{{ $kd->nama_kader }}</option>@endforeach
                    </select>
                </div>
                <div><label class="label-field">Tanggal *</label><input type="date" name="tanggal_penyuluhan" required value="{{ now()->toDateString() }}" class="input-field"></div>
                <div><label class="label-field">Ringkasan Materi</label><textarea name="ringkasan_materi" rows="2" class="input-field"></textarea></div>
                <button type="submit" class="btn-primary w-full">Simpan Penyuluhan</button>
            </form>
        </div>
        <div class="card overflow-hidden lg:col-span-2">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200 text-xs text-slate-600 text-left">
                        <tr><th class="px-4 py-3">Tanggal</th><th class="px-4 py-3">Topik</th><th class="px-4 py-3">Sasaran</th><th class="px-4 py-3">Kader</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($penyuluhan as $r)
                            <tr>
                                <td class="px-4 py-2.5 text-xs whitespace-nowrap">{{ $r->tanggal_penyuluhan->format('d/m/Y') }}</td>
                                <td class="px-4 py-2.5 font-medium text-xs">{{ $r->topik_penyuluhan }}</td>
                                <td class="px-4 py-2.5 text-xs">{{ $r->kunjungan?->peserta?->nama_lengkap ?? $r->jadwal?->nama_acara ?? 'Kelompok' }}</td>
                                <td class="px-4 py-2.5 text-xs">{{ $r->kaderPemberi?->nama_kader ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-8 text-center text-xs text-slate-400">Belum ada catatan penyuluhan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-slate-100">{{ $penyuluhan->appends(['tab'=>'penyuluhan'])->links() }}</div>
        </div>
    </div>
@endif

@if ($tab === 'rujukan')
    <div class="grid lg:grid-cols-3 gap-6">
        <div class="card p-5">
            <h2 class="text-sm font-bold text-slate-900 mb-3">+ Catat Rujukan</h2>
            <form method="POST" action="{{ route('pelayanan.rujukan.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="label-field">Kunjungan *</label>
                    <select name="id_kunjungan" required class="input-field">
                        <option value="">-- Pilih Kunjungan --</option>
                        @foreach($kunjunganList as $kj)
                            <option value="{{ $kj->id_kunjungan }}">{{ $kj->tanggal_kunjungan->format('d/m/Y') }} — {{ $kj->peserta->nama_lengkap }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label-field">Sumber Rujukan *</label>
                    <select name="sumber_rujukan" class="input-field">
                        <option value="bayi_balita">Pemeriksaan Bayi/Balita</option>
                        <option value="ibu_hamil">Pemeriksaan Ibu Hamil</option>
                        <option value="lansia_bulanan">Pemeriksaan Lansia Bulanan</option>
                        <option value="indera">Pemeriksaan Indera</option>
                        <option value="ppok_puma">Skrining PPOK PUMA</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>
                <div>
                    <label class="label-field">Fasilitas Tujuan *</label>
                    <select name="fasilitas_tujuan" class="input-field">
                        <option value="puskesmas">Puskesmas</option>
                        <option value="pustu">Pustu</option>
                        <option value="rumah_sakit">Rumah Sakit</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>
                <div><label class="label-field">Nama Fasilitas</label><input type="text" name="nama_fasilitas" class="input-field"></div>
                <div><label class="label-field">Alasan Rujukan *</label><textarea name="alasan_rujukan" required rows="2" class="input-field"></textarea></div>
                <div><label class="label-field">Tanggal *</label><input type="date" name="tanggal_rujukan" required value="{{ now()->toDateString() }}" class="input-field"></div>
                <button type="submit" class="btn-primary w-full">Simpan Rujukan</button>
            </form>
        </div>
        <div class="card overflow-hidden lg:col-span-2">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200 text-xs text-slate-600 text-left">
                        <tr><th class="px-4 py-3">Tanggal</th><th class="px-4 py-3">Peserta &amp; Alasan</th><th class="px-4 py-3">Tujuan</th><th class="px-4 py-3">Tindak Lanjut</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($rujukan as $r)
                            <tr>
                                <td class="px-4 py-2.5 text-xs whitespace-nowrap">{{ $r->tanggal_rujukan->format('d/m/Y') }}</td>
                                <td class="px-4 py-2.5">
                                    <div class="font-medium text-xs">{{ $r->kunjungan->peserta->nama_lengkap }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $r->alasan_rujukan }}</div>
                                </td>
                                <td class="px-4 py-2.5 text-xs capitalize">{{ str_replace('_', ' ', $r->fasilitas_tujuan) }}</td>
                                <td class="px-4 py-2.5">
                                    <form method="POST" action="{{ route('pelayanan.rujukan.update', $r->id_rujukan) }}" class="flex items-center gap-1.5">
                                        @csrf @method('PATCH')
                                        <select name="status_tindak_lanjut" class="text-xs rounded border border-slate-300 px-1.5 py-1">
                                            @foreach(['dirujuk'=>'Dirujuk','sudah_datang'=>'Sudah Datang','selesai'=>'Selesai','batal'=>'Batal'] as $val=>$lbl)
                                                <option value="{{ $val }}" @selected($r->status_tindak_lanjut === $val)>{{ $lbl }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="px-2 py-1 text-[11px] rounded bg-melati-700 text-white">Simpan</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-8 text-center text-xs text-slate-400">Belum ada catatan rujukan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-slate-100">{{ $rujukan->appends(['tab'=>'rujukan'])->links() }}</div>
        </div>
    </div>
@endif
@endsection

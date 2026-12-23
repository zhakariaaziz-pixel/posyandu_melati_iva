@extends('layouts.app')
@section('title', $mode === 'create' ? 'Tambah Peserta' : 'Edit Peserta')
@section('header', $mode === 'create' ? 'Tambah Peserta Baru' : 'Edit Data Peserta')
@section('subheader', 'NIK bersifat opsional. Sistem membuat ID peserta unik secara otomatis.')

@section('content')
<form method="POST" action="{{ $mode === 'create' ? route('peserta.store') : route('peserta.update', $peserta->id_peserta) }}" class="space-y-6 max-w-4xl">
    @csrf
    @if($mode === 'edit') @method('PUT') @endif
    <input type="hidden" name="sync_penyakit_flag" value="1">

    <div class="card p-6">
        <h2 class="text-sm font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100">A. Identitas Utama Peserta</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="label-field">Kategori Peserta *</label>
                <select name="id_kategori_saat_ini" id="kategoriSelect" required class="input-field" onchange="toggleExtraFields()">
                    @foreach ($kategoriList as $kat)
                        <option value="{{ $kat->id_kategori }}" data-kode="{{ $kat->kode_kategori }}" @selected(old('id_kategori_saat_ini', $peserta->id_kategori_saat_ini) == $kat->id_kategori)>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="label-field">NIK (opsional, 16 digit)</label>
                <input type="text" name="nik" maxlength="16" value="{{ old('nik', $peserta->nik) }}" class="input-field font-mono" placeholder="Kosongkan jika belum punya NIK">
            </div>
            <div class="md:col-span-2">
                <label class="label-field">Nama Lengkap *</label>
                <input type="text" name="nama_lengkap" required value="{{ old('nama_lengkap', $peserta->nama_lengkap) }}" class="input-field">
            </div>
            <div>
                <label class="label-field">Jenis Kelamin *</label>
                <select name="jenis_kelamin" required class="input-field">
                    <option value="L" @selected(old('jenis_kelamin', $peserta->jenis_kelamin) === 'L')>Laki-laki</option>
                    <option value="P" @selected(old('jenis_kelamin', $peserta->jenis_kelamin) === 'P')>Perempuan</option>
                </select>
            </div>
            <div>
                <label class="label-field">Status Peserta *</label>
                <select name="status_peserta" required class="input-field">
                    @foreach (['aktif', 'pindah', 'meninggal', 'nonaktif'] as $st)
                        <option value="{{ $st }}" @selected(old('status_peserta', $peserta->status_peserta) === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="label-field">Tempat Lahir</label>
                <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $peserta->tempat_lahir) }}" class="input-field">
            </div>
            <div>
                <label class="label-field">Tanggal Lahir *</label>
                <input type="date" name="tanggal_lahir" required value="{{ old('tanggal_lahir', $peserta->tanggal_lahir?->toDateString()) }}" class="input-field">
            </div>
            <div>
                <label class="label-field">No. Telepon / HP</label>
                <input type="text" name="no_telepon" value="{{ old('no_telepon', $peserta->no_telepon) }}" class="input-field">
            </div>
            <div>
                <label class="label-field">Nama Orang Tua / Wali</label>
                <input type="text" name="nama_orang_tua_wali" value="{{ old('nama_orang_tua_wali', $peserta->nama_orang_tua_wali) }}" class="input-field" placeholder="Untuk bayi/balita atau pendamping lansia">
            </div>
        </div>
    </div>

    <div class="card p-6">
        <h2 class="text-sm font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100">B. Alamat Wilayah</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
                <label class="label-field">Alamat Lengkap</label>
                <textarea name="alamat" rows="2" class="input-field">{{ old('alamat', $peserta->alamat) }}</textarea>
            </div>
            <div>
                <label class="label-field">Dusun</label>
                <input type="text" name="dusun" value="{{ old('dusun', $peserta->dusun) }}" class="input-field">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="label-field">RT</label>
                    <input type="text" name="rt" maxlength="5" value="{{ old('rt', $peserta->rt) }}" class="input-field">
                </div>
                <div>
                    <label class="label-field">RW</label>
                    <input type="text" name="rw" maxlength="5" value="{{ old('rw', $peserta->rw) }}" class="input-field">
                </div>
            </div>
            <div>
                <label class="label-field">Desa / Kelurahan</label>
                <input type="text" name="desa_kelurahan" value="{{ old('desa_kelurahan', $peserta->desa_kelurahan) }}" class="input-field">
            </div>
            <div>
                <label class="label-field">Kecamatan</label>
                <input type="text" name="kecamatan" value="{{ old('kecamatan', $peserta->kecamatan) }}" class="input-field">
            </div>
        </div>
    </div>

    <div id="sectionBayiLahir" class="card p-6">
        <h2 class="text-sm font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100">C. Data Kelahiran (Bayi / Balita)</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="label-field">Berat Badan Lahir (gram)</label>
                <input type="number" name="berat_badan_lahir_gram" value="{{ old('berat_badan_lahir_gram', $peserta->berat_badan_lahir_gram) }}" class="input-field" placeholder="Contoh: 3100">
            </div>
            <div>
                <label class="label-field">Panjang Badan Lahir (cm)</label>
                <input type="number" step="0.01" name="panjang_badan_lahir_cm" value="{{ old('panjang_badan_lahir_cm', $peserta->panjang_badan_lahir_cm) }}" class="input-field" placeholder="Contoh: 49.5">
            </div>
        </div>
    </div>

    <div id="sectionSosialPenyakit" class="card p-6 space-y-5">
        <h2 class="text-sm font-bold text-slate-900 pb-2 border-b border-slate-100">D. Data Sosial &amp; Riwayat Penyakit (Ibu Hamil / Lansia)</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="label-field">Status Perkawinan</label>
                <select name="status_perkawinan" class="input-field">
                    <option value="">-- Pilih --</option>
                    @foreach (['menikah' => 'Menikah', 'tidak_menikah' => 'Tidak Menikah', 'cerai_hidup' => 'Cerai Hidup', 'cerai_mati' => 'Cerai Mati'] as $val => $lbl)
                        <option value="{{ $val }}" @selected(old('status_perkawinan', $peserta->status_perkawinan) === $val)>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="label-field">Pekerjaan</label>
                <input type="text" name="pekerjaan" value="{{ old('pekerjaan', $peserta->pekerjaan) }}" class="input-field">
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-6 pt-2">
            <div>
                <div class="text-xs font-semibold text-slate-700 mb-2">Riwayat Penyakit Pribadi</div>
                <div class="space-y-1.5">
                    @foreach ($penyakitList as $pk)
                        <label class="flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                            <input type="checkbox" name="penyakit_pribadi[]" value="{{ $pk->id_jenis_penyakit }}"
                                   @checked(in_array($pk->id_jenis_penyakit, old('penyakit_pribadi', $riwayatPribadiIds)))
                                   class="rounded border-slate-300 text-melati-700 focus:ring-melati-500">
                            {{ $pk->nama_penyakit }}
                        </label>
                    @endforeach
                </div>
            </div>
            <div>
                <div class="text-xs font-semibold text-slate-700 mb-2">Riwayat Penyakit Keluarga</div>
                <div class="space-y-1.5">
                    @foreach ($penyakitList as $pk)
                        <label class="flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                            <input type="checkbox" name="penyakit_keluarga[]" value="{{ $pk->id_jenis_penyakit }}"
                                   @checked(in_array($pk->id_jenis_penyakit, old('penyakit_keluarga', $riwayatKeluargaIds)))
                                   class="rounded border-slate-300 text-melati-700 focus:ring-melati-500">
                            {{ $pk->nama_penyakit }}
                        </label>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="flex items-center gap-3">
        <button type="submit" class="btn-primary">{{ $mode === 'create' ? 'Simpan Peserta' : 'Simpan Perubahan' }}</button>
        <a href="{{ route('peserta.index') }}" class="btn-secondary">Batal</a>
    </div>
</form>
@endsection

@push('scripts')
<script>
function toggleExtraFields() {
    const sel = document.getElementById('kategoriSelect');
    const kode = sel.options[sel.selectedIndex]?.dataset?.kode || '';
    const isAnak = (kode === 'BAYI' || kode === 'BALITA');
    document.getElementById('sectionBayiLahir').style.display = isAnak ? '' : 'none';
    document.getElementById('sectionSosialPenyakit').style.display = isAnak ? 'none' : '';
}
toggleExtraFields();
</script>
@endpush

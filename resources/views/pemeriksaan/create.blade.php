@extends('layouts.app')
@section('title', 'Catat Pemeriksaan')
@section('header', 'Form Kunjungan & Pemeriksaan')
@section('subheader', 'Pilih peserta — bagian pemeriksaan menyesuaikan kategori secara otomatis')

@section('content')
<div class="mb-5 rounded-xl bg-amberwarm-50 border border-amberwarm-100 px-4 py-3 text-xs text-slate-700">
    <strong>Catatan Medis:</strong> Tidak semua kolom wajib diisi pada setiap kunjungan — isi sesuai pelayanan yang benar-benar dilakukan. Hasil skrining membantu pemantauan awal dan <strong>bukan diagnosis medis otomatis</strong>.
</div>

<form method="POST" action="{{ route('pemeriksaan.store') }}" class="space-y-6 max-w-5xl">
    @csrf
    {{-- Info Kunjungan --}}
    <div class="card p-6">
        <h2 class="text-sm font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100">1. Informasi Kunjungan</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div class="md:col-span-2 lg:col-span-2">
                <label class="label-field">Pilih Peserta *</label>
                <select name="id_peserta" id="pesertaSelect" required class="input-field" onchange="switchKategoriForm()">
                    <option value="">-- Pilih Peserta --</option>
                    @foreach($pesertaList as $p)
                        <option value="{{ $p->id_peserta }}"
                                data-kode="{{ $p->kategori->kode_kategori }}"
                                data-umur="{{ $p->umur_tahun }}"
                                @selected(old('id_peserta', $selectedPeserta?->id_peserta) == $p->id_peserta)>
                            {{ $p->nomor_identitas_peserta }} — {{ $p->nama_lengkap }} ({{ $p->kategori->nama_kategori }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="label-field">Tanggal Kunjungan *</label>
                <input type="date" name="tanggal_kunjungan" required value="{{ old('tanggal_kunjungan', now()->toDateString()) }}" class="input-field">
            </div>
            <div>
                <label class="label-field">Jadwal Kegiatan (opsional)</label>
                <select name="id_jadwal" class="input-field">
                    <option value="">Di luar jadwal / Kunjungan rumah</option>
                    @foreach($jadwalList as $j)
                        <option value="{{ $j->id_jadwal }}">{{ $j->tanggal_kegiatan->format('d/m/Y') }} — {{ $j->nama_acara }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="label-field">Tempat Layanan *</label>
                <select name="tempat_layanan" class="input-field">
                    <option value="posyandu">Posyandu</option>
                    <option value="kunjungan_rumah">Kunjungan Rumah</option>
                    <option value="lainnya">Lainnya</option>
                </select>
            </div>
            <div>
                <label class="label-field">Kader Pencatat</label>
                <select name="id_kader_pencatat" class="input-field">
                    <option value="">-- Otomatis akun login --</option>
                    @foreach($kaderList as $kd)
                        <option value="{{ $kd->id_kader }}">{{ $kd->nama_kader }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2 lg:col-span-3">
                <label class="label-field">Keluhan Umum</label>
                <input type="text" name="keluhan_umum" class="input-field" placeholder="Keluhan yang disampaikan peserta (jika ada)">
            </div>
        </div>
    </div>

    {{-- BAYI & BALITA --}}
    <div id="formBayiBalita" class="card p-6 hidden space-y-5">
        <h2 class="text-sm font-bold text-melati-800 pb-2 border-b border-slate-100">2. Pemeriksaan Bayi &amp; Balita</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div><label class="label-field">Berat Badan (kg)</label><input type="number" step="0.01" name="bb_berat_badan_kg" class="input-field"></div>
            <div><label class="label-field">PB / TB (cm)</label><input type="number" step="0.01" name="bb_panjang_tinggi_cm" class="input-field"></div>
            <div><label class="label-field">Cara Ukur TB</label><select name="bb_cara_ukur_tb" class="input-field"><option value="">--</option><option value="telentang">Telentang</option><option value="berdiri">Berdiri</option></select></div>
            <div><label class="label-field">Lingkar Kepala (cm)</label><input type="number" step="0.01" name="bb_lingkar_kepala_cm" class="input-field"></div>
            <div><label class="label-field">LiLA (cm)</label><input type="number" step="0.01" name="bb_lila_cm" class="input-field"></div>
            <div><label class="label-field">Warna LiLA</label><select name="bb_status_lila" class="input-field"><option value="">--</option><option value="hijau">Hijau (H)</option><option value="merah">Merah (M)</option></select></div>
            <div><label class="label-field">Status Pertumbuhan BB</label><select name="bb_status_pertumbuhan" class="input-field"><option value="">--</option>@foreach(['naik'=>'Naik','tidak_naik'=>'Tidak Naik','bb_tetap'=>'BB Tetap','bb_turun'=>'BB Turun','bgm'=>'BGM','bb_lebih_oranye'=>'Di atas garis oranye','baru'=>'Baru'] as $v=>$l)<option value="{{ $v }}">{{ $l }}</option>@endforeach</select></div>
            <div><label class="label-field">Status Gizi (BB/PB atau BB/TB)</label><select name="bb_status_bb_pb_tb" class="input-field"><option value="">--</option>@foreach(['gizi_buruk'=>'Gizi Buruk','gizi_kurang'=>'Gizi Kurang','gizi_baik'=>'Gizi Baik','berisiko_gizi_lebih'=>'Risiko Gizi Lebih','gizi_lebih'=>'Gizi Lebih','obesitas'=>'Obesitas'] as $v=>$l)<option value="{{ $v }}">{{ $l }}</option>@endforeach</select></div>
            <div><label class="label-field">Status BB/U</label><select name="bb_status_bb_u" class="input-field"><option value="">--</option>@foreach(['gizi_buruk'=>'Gizi Buruk','gizi_kurang'=>'Gizi Kurang','gizi_baik'=>'Gizi Baik','berisiko_gizi_lebih'=>'Risiko Gizi Lebih','gizi_lebih'=>'Gizi Lebih','obesitas'=>'Obesitas'] as $v=>$l)<option value="{{ $v }}">{{ $l }}</option>@endforeach</select></div>
            <div><label class="label-field">Status PB/TB/U</label><select name="bb_status_pb_tb_u" class="input-field"><option value="">--</option><option value="sangat_pendek">Sangat Pendek</option><option value="pendek">Pendek</option><option value="normal">Normal</option><option value="tinggi">Tinggi</option></select></div>
            <div><label class="label-field">Status Lingkar Kepala</label><select name="bb_status_lk" class="input-field"><option value="">--</option><option value="kurang_dari_normal">Kurang dari Normal</option><option value="normal">Normal</option><option value="melebihi_normal">Melebihi Normal</option></select></div>
            <div><label class="label-field">Perkembangan Anak</label><select name="bb_hasil_perkembangan" class="input-field"><option value="">--</option><option value="lengkap">Lengkap (Hijau)</option><option value="tidak_lengkap">Tidak Lengkap (Kuning)</option></select></div>
            <div><label class="label-field">ASI Eksklusif</label><select name="bb_asi_eksklusif" class="input-field"><option value="">--</option><option value="ya">Ya</option><option value="tidak">Tidak</option></select></div>
            <div><label class="label-field">MP-ASI Sesuai</label><select name="bb_mp_asi_sesuai" class="input-field"><option value="">--</option><option value="ya">Ya</option><option value="tidak">Tidak</option></select></div>
            <div><label class="label-field">Patuh MT Pangan Lokal</label><select name="bb_patuh_mt" class="input-field"><option value="">--</option><option value="ya">Ya</option><option value="tidak">Tidak</option></select></div>
            <div class="flex items-end pb-2"><label class="flex items-center gap-2 text-xs text-slate-700"><input type="checkbox" name="bb_obat_cacing" value="1" class="rounded border-slate-300 text-melati-700"> Diberikan Obat Cacing</label></div>
        </div>
        <div class="pt-3 border-t border-slate-100">
            <div class="text-xs font-semibold text-slate-700 mb-2">Skrining Gejala TBC Bayi/Balita (rujuk jika ≥ 2 gejala Ya)</div>
            <div class="grid sm:grid-cols-2 gap-2 text-xs">
                <label class="flex items-center gap-2"><input type="checkbox" name="bb_tbc_batuk" value="1" class="rounded text-melati-700"> Batuk terus menerus</label>
                <label class="flex items-center gap-2"><input type="checkbox" name="bb_tbc_demam" value="1" class="rounded text-melati-700"> Demam ≥ 2 minggu</label>
                <label class="flex items-center gap-2"><input type="checkbox" name="bb_tbc_bb" value="1" class="rounded text-melati-700"> BB tidak naik/turun 2 bulan berturut-turut</label>
                <label class="flex items-center gap-2"><input type="checkbox" name="bb_tbc_kontak" value="1" class="rounded text-melati-700"> Kontak erat pasien TBC</label>
            </div>
        </div>
        <div class="pt-3 border-t border-slate-100">
            <div class="text-xs font-semibold text-slate-700 mb-2">Imunisasi (opsional — boleh pilih lebih dari satu)</div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-xs">
                @foreach($imunisasiList as $im)
                    <label class="flex items-center gap-1.5"><input type="checkbox" name="imunisasi_ids[]" value="{{ $im->id_jenis_imunisasi }}" class="rounded text-melati-700"> {{ $im->nama_imunisasi }}</label>
                @endforeach
            </div>
        </div>
    </div>

    {{-- IBU HAMIL --}}
    <div id="formIbuHamil" class="card p-6 hidden space-y-4">
        <h2 class="text-sm font-bold text-melati-800 pb-2 border-b border-slate-100">2. Pemeriksaan Ibu Hamil</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="md:col-span-3">
                <label class="label-field">Pilih Episode Kehamilan Berjalan (kosongkan untuk membuat episode baru)</label>
                <select name="id_kehamilan" id="kehamilanSelect" class="input-field">
                    <option value="">-- Buat Episode Kehamilan Baru --</option>
                    @foreach($pesertaList->where('kategori.kode_kategori', 'BUMIL') as $ib)
                        @foreach($ib->riwayatKehamilan as $h)
                            <option value="{{ $h->id_kehamilan }}" data-peserta="{{ $ib->id_peserta }}">{{ $ib->nama_lengkap }} — Hamil ke-{{ $h->kehamilan_ke }} (HPL: {{ $h->hpl?->format('d/m/Y') ?? '-' }})</option>
                        @endforeach
                    @endforeach
                </select>
            </div>
            <div><label class="label-field">HPHT (jika episode baru)</label><input type="date" name="bumil_hpht" class="input-field"></div>
            <div><label class="label-field">HPL (auto jika HPHT diisi)</label><input type="date" name="bumil_hpl" class="input-field"></div>
            <div><label class="label-field">Usia Kehamilan (minggu)</label><input type="number" name="bumil_usia_minggu" class="input-field"></div>
            <div><label class="label-field">Berat Badan (kg)</label><input type="number" step="0.01" name="bumil_bb_kg" class="input-field"></div>
            <div><label class="label-field">Tinggi Badan (cm)</label><input type="number" step="0.01" name="bumil_tb_cm" class="input-field"></div>
            <div><label class="label-field">LiLA (cm)</label><input type="number" step="0.01" name="bumil_lila_cm" class="input-field"></div>
            <div><label class="label-field">TD Sistolik (mmHg)</label><input type="number" name="bumil_td_sistolik" class="input-field"></div>
            <div><label class="label-field">TD Diastolik (mmHg)</label><input type="number" name="bumil_td_diastolik" class="input-field"></div>
            <div><label class="label-field">Konsumsi TTD</label><select name="bumil_konsumsi_ttd" class="input-field"><option value="">--</option><option value="ya">Ya</option><option value="tidak">Tidak</option></select></div>
            <div><label class="label-field">Jumlah TTD Diberikan</label><input type="number" name="bumil_jumlah_ttd" class="input-field" placeholder="30"></div>
            <div><label class="label-field">Status Risiko Kehamilan</label><select name="bumil_status_risiko" class="input-field"><option value="">--</option><option value="normal">Normal</option><option value="kek">KEK</option><option value="anemia">Anemia</option><option value="risiko_tinggi">Risiko Tinggi</option><option value="perlu_evaluasi">Perlu Evaluasi</option></select></div>
            <div class="md:col-span-3"><label class="label-field">Hasil Pemeriksaan / Catatan</label><textarea name="bumil_hasil" rows="2" class="input-field"></textarea></div>
        </div>
    </div>

    {{-- LANSIA (Bulanan, 6 Bulanan Indera, Tahunan PPOK PUMA) --}}
    <div id="formLansia" class="hidden space-y-5">
        <div class="card p-6 space-y-4">
            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                <h2 class="text-sm font-bold text-melati-800">2A. Pemeriksaan Rutin Bulanan Lansia</h2>
                <label class="text-xs flex items-center gap-2"><input type="checkbox" name="isi_lansia_bulanan" value="1" checked class="rounded text-melati-700"> Simpan pemeriksaan bulanan</label>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div><label class="label-field">Berat Badan (kg)</label><input type="number" step="0.01" id="lnBb" name="ln_bb_kg" class="input-field" oninput="hitungImt()"></div>
                <div><label class="label-field">Tinggi Badan (cm)</label><input type="number" step="0.01" id="lnTb" name="ln_tb_cm" class="input-field" oninput="hitungImt()"></div>
                <div><label class="label-field">IMT (otomatis)</label><input type="text" id="lnImtPreview" readonly class="input-field bg-slate-50 font-semibold" placeholder="-"></div>
                <div><label class="label-field">Lingkar Perut (cm)</label><input type="number" step="0.01" name="ln_lingkar_perut_cm" class="input-field"></div>
                <div><label class="label-field">LiLA (cm)</label><input type="number" step="0.01" name="ln_lila_cm" class="input-field"></div>
                <div><label class="label-field">TD Sistolik (mmHg)</label><input type="number" name="ln_td_sistolik" class="input-field"></div>
                <div><label class="label-field">TD Diastolik (mmHg)</label><input type="number" name="ln_td_diastolik" class="input-field"></div>
                <div><label class="label-field">Gula Darah (mg/dl, jika dicek)</label><input type="number" step="0.01" name="ln_gula_darah" class="input-field"></div>
            </div>
            <div class="grid md:grid-cols-2 gap-4 pt-3 border-t border-slate-100 text-xs">
                <div>
                    <div class="font-semibold text-slate-700 mb-2">Skrining Gejala TBC (risiko jika ≥ 1 gejala Ya)</div>
                    <div class="space-y-1.5">
                        <label class="flex items-center gap-2"><input type="checkbox" name="ln_tbc_batuk" value="1" class="rounded text-melati-700"> Batuk terus menerus</label>
                        <label class="flex items-center gap-2"><input type="checkbox" name="ln_tbc_demam" value="1" class="rounded text-melati-700"> Demam ≥ 2 minggu</label>
                        <label class="flex items-center gap-2"><input type="checkbox" name="ln_tbc_bb" value="1" class="rounded text-melati-700"> BB tetap/turun 2 bulan berturut-turut</label>
                        <label class="flex items-center gap-2"><input type="checkbox" name="ln_tbc_kontak" value="1" class="rounded text-melati-700"> Kontak erat pasien TBC</label>
                    </div>
                </div>
                <div>
                    <div class="font-semibold text-slate-700 mb-2">Perilaku Berisiko</div>
                    <div class="space-y-1.5">
                        <label class="flex items-center gap-2"><input type="checkbox" name="ln_risiko_merokok" value="1" class="rounded text-melati-700"> Merokok</label>
                        <label class="flex items-center gap-2"><input type="checkbox" name="ln_risiko_gula" value="1" class="rounded text-melati-700"> Konsumsi Tinggi Gula</label>
                        <label class="flex items-center gap-2"><input type="checkbox" name="ln_risiko_garam" value="1" class="rounded text-melati-700"> Konsumsi Tinggi Garam</label>
                        <label class="flex items-center gap-2"><input type="checkbox" name="ln_risiko_lemak" value="1" class="rounded text-melati-700"> Konsumsi Tinggi Lemak</label>
                    </div>
                </div>
            </div>
        </div>

        <div class="card p-6">
            <label class="flex items-center gap-2 font-bold text-sm text-melati-800 cursor-pointer">
                <input type="checkbox" name="isi_indera" value="1" id="toggleIndera" class="rounded text-melati-700" onchange="document.getElementById('bodyIndera').classList.toggle('hidden', !this.checked)">
                2B. Tambah Pemeriksaan 6 Bulanan (Mata &amp; Pendengaran)
            </label>
            <div id="bodyIndera" class="hidden grid grid-cols-2 md:grid-cols-4 gap-4 mt-4 pt-3 border-t border-slate-100">
                <div><label class="label-field">Mata Kanan</label><select name="ind_mata_kanan" class="input-field"><option value="normal">Normal</option><option value="gangguan">Gangguan</option><option value="tidak_diperiksa">Tidak Diperiksa</option></select></div>
                <div><label class="label-field">Mata Kiri</label><select name="ind_mata_kiri" class="input-field"><option value="normal">Normal</option><option value="gangguan">Gangguan</option><option value="tidak_diperiksa">Tidak Diperiksa</option></select></div>
                <div><label class="label-field">Telinga Kanan</label><select name="ind_telinga_kanan" class="input-field"><option value="normal">Normal</option><option value="gangguan">Gangguan</option><option value="tidak_diperiksa">Tidak Diperiksa</option></select></div>
                <div><label class="label-field">Telinga Kiri</label><select name="ind_telinga_kiri" class="input-field"><option value="normal">Normal</option><option value="gangguan">Gangguan</option><option value="tidak_diperiksa">Tidak Diperiksa</option></select></div>
            </div>
        </div>

        <div class="card p-6">
            <label class="flex items-center gap-2 font-bold text-sm text-melati-800 cursor-pointer">
                <input type="checkbox" name="isi_puma" value="1" id="togglePuma" class="rounded text-melati-700" onchange="document.getElementById('bodyPuma').classList.toggle('hidden', !this.checked)">
                2C. Tambah Skrining Tahunan PPOK PUMA (khusus usia ≥ 40 tahun)
            </label>
            <div id="bodyPuma" class="hidden space-y-3 mt-4 pt-3 border-t border-slate-100">
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="label-field">Riwayat Merokok</label>
                        <select name="puma_merokok" class="input-field">
                            <option value="tidak">Tidak merokok (skor 0)</option>
                            <option value="kurang_20_bks_th">&lt; 20 bks/tahun (skor 0)</option>
                            <option value="20_30_bks_th">20–30 bks/tahun (skor 1)</option>
                            <option value="lebih_30_bks_th">&gt; 30 bks/tahun (skor 2)</option>
                        </select>
                    </div>
                    <div><label class="label-field">Jumlah Rokok/Hari (jika merokok)</label><input type="number" name="puma_rokok_hari" class="input-field"></div>
                </div>
                <div class="space-y-1.5 text-xs">
                    <label class="flex items-center gap-2"><input type="checkbox" name="puma_napas_pendek" value="1" class="rounded text-melati-700"> Pernah merasa napas pendek saat berjalan cepat/menanjak?</label>
                    <label class="flex items-center gap-2"><input type="checkbox" name="puma_dahak" value="1" class="rounded text-melati-700"> Mempunyai dahak dari paru saat tidak sedang flu?</label>
                    <label class="flex items-center gap-2"><input type="checkbox" name="puma_batuk" value="1" class="rounded text-melati-700"> Batuk walau tidak sedang flu?</label>
                    <label class="flex items-center gap-2"><input type="checkbox" name="puma_spirometri" value="1" class="rounded text-melati-700"> Pernah diminta nakes melakukan pemeriksaan spirometri/peakflow meter?</label>
                </div>
            </div>
        </div>
    </div>

    {{-- Layanan Tambahan Opsional (Vitamin, PMT, Penyuluhan, Rujukan) --}}
    <div class="card p-6">
        <h2 class="text-sm font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100">3. Pelayanan Tambahan &amp; Tindak Lanjut (Opsional)</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div>
                <label class="label-field">Vitamin A</label>
                <select name="jenis_vitamin" class="input-field">
                    <option value="">Tidak diberikan</option>
                    <option value="vitamin_a_biru">Vitamin A Biru (6–11 bln)</option>
                    <option value="vitamin_a_merah">Vitamin A Merah (12–59 bln)</option>
                </select>
            </div>
            <div>
                <label class="label-field">Menu PMT (jika diberikan)</label>
                <input type="text" name="nama_menu_pmt" class="input-field" placeholder="Contoh: Bubur kacang hijau">
            </div>
            <div>
                <label class="label-field">Topik Edukasi / Penyuluhan</label>
                <input type="text" name="topik_penyuluhan" class="input-field" placeholder="Tema edukasi yang diberikan">
            </div>
            <div>
                <label class="label-field">Fasilitas Rujukan (jika dirujuk)</label>
                <select name="fasilitas_tujuan" class="input-field">
                    <option value="puskesmas">Puskesmas</option>
                    <option value="pustu">Pustu</option>
                    <option value="rumah_sakit">Rumah Sakit</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="label-field">Alasan Rujukan (isi hanya jika peserta dirujuk)</label>
                <input type="text" name="alasan_rujukan" class="input-field" placeholder="Contoh: Indikasi risiko hasil pemeriksaan">
            </div>
        </div>
    </div>

    <div class="flex items-center gap-3">
        <button type="submit" class="btn-primary">Simpan Kunjungan &amp; Pemeriksaan</button>
        <a href="{{ route('pemeriksaan.index') }}" class="btn-secondary">Batal</a>
    </div>
</form>
@endsection

@push('scripts')
<script>
function switchKategoriForm() {
    const sel = document.getElementById('pesertaSelect');
    const opt = sel.options[sel.selectedIndex];
    const kode = opt?.dataset?.kode || '';
    document.getElementById('formBayiBalita').classList.toggle('hidden', !(kode === 'BAYI' || kode === 'BALITA'));
    document.getElementById('formIbuHamil').classList.toggle('hidden', kode !== 'BUMIL');
    document.getElementById('formLansia').classList.toggle('hidden', kode !== 'LANSIA');
}
function hitungImt() {
    const bb = parseFloat(document.getElementById('lnBb').value);
    const tb = parseFloat(document.getElementById('lnTb').value);
    const out = document.getElementById('lnImtPreview');
    if (bb > 0 && tb > 0) {
        const imt = bb / Math.pow(tb / 100, 2);
        const st = imt < 18.5 ? 'Risiko Kurus' : (imt > 24.9 ? 'Risiko Lebih' : 'Normal');
        out.value = imt.toFixed(2) + ' (' + st + ')';
    } else {
        out.value = '-';
    }
}
switchKategoriForm();
</script>
@endpush

<?php

namespace Tests\Feature;

use App\Models\KategoriPeserta;
use App\Models\Kunjungan;
use App\Models\Pengguna;
use App\Models\Peserta;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class PosyanduAppTest extends TestCase
{
    use DatabaseTransactions;

    public function test_guest_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/login')->assertStatus(200)->assertSee('Posyandu Melati IVA');
    }

    public function test_admin_and_kader_login_and_role_access(): void
    {
        $this->post('/login', ['username' => 'admin', 'password' => 'admin12345'])
            ->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertStatus(200)->assertSee('Dashboard Posyandu Melati IVA');
        $this->get('/pengguna')->assertStatus(200);
        $this->get('/audit-log')->assertStatus(200);
        $this->post('/logout')->assertRedirect('/login');

        $this->post('/login', ['username' => 'kader1', 'password' => 'kader12345'])
            ->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertStatus(200);
        $this->get('/peserta')->assertStatus(200);
        $this->get('/pengguna')->assertStatus(403);
        $this->get('/audit-log')->assertStatus(403);
    }

    public function test_only_four_categories_exist(): void
    {
        $codes = KategoriPeserta::orderBy('id_kategori')->pluck('kode_kategori')->all();
        $this->assertSame(['BAYI', 'BALITA', 'BUMIL', 'LANSIA'], $codes);
    }

    public function test_peserta_crud_without_nik_and_soft_delete_keeps_history(): void
    {
        $kader = Pengguna::where('username', 'kader1')->firstOrFail();
        $this->actingAs($kader);

        $res = $this->post('/peserta', [
            'id_kategori_saat_ini' => 1,
            'nik' => null,
            'nama_lengkap' => '[TEST] Bayi Tanpa NIK',
            'jenis_kelamin' => 'P',
            'tanggal_lahir' => now()->subMonths(4)->toDateString(),
            'nama_orang_tua_wali' => '[TEST] Ortu',
            'status_peserta' => 'aktif',
            'sync_penyakit_flag' => '1',
        ]);
        $res->assertRedirect();

        $peserta = Peserta::where('nama_lengkap', '[TEST] Bayi Tanpa NIK')->firstOrFail();
        $this->assertNull($peserta->nik);

        // Simpan pemeriksaan bayi
        $this->post('/pemeriksaan', [
            'id_peserta' => $peserta->id_peserta,
            'tanggal_kunjungan' => now()->toDateString(),
            'tempat_layanan' => 'posyandu',
            'bb_berat_badan_kg' => 6.2,
            'bb_panjang_tinggi_cm' => 61.5,
            'bb_status_pertumbuhan' => 'naik',
            'bb_status_bb_pb_tb' => 'gizi_baik',
            'bb_hasil_perkembangan' => 'lengkap',
        ])->assertRedirect();

        // Update peserta
        $this->put("/peserta/{$peserta->id_peserta}", [
            'id_kategori_saat_ini' => 1,
            'nik' => null,
            'nama_lengkap' => '[TEST] Bayi Update',
            'jenis_kelamin' => 'P',
            'tanggal_lahir' => $peserta->tanggal_lahir->toDateString(),
            'status_peserta' => 'aktif',
            'sync_penyakit_flag' => '1',
        ])->assertRedirect();

        // Soft delete -> riwayat kunjungan tetap ada!
        $this->delete("/peserta/{$peserta->id_peserta}")->assertRedirect('/peserta');
        $this->assertSoftDeleted('peserta', ['id_peserta' => $peserta->id_peserta]);
        $this->assertSame(1, Kunjungan::where('id_peserta', $peserta->id_peserta)->count());
    }

    public function test_reports_pdf_and_excel_export(): void
    {
        $admin = Pengguna::where('username', 'admin')->firstOrFail();
        $this->actingAs($admin);

        $this->get('/laporan?jenis=bulanan&periode=2026-12')->assertStatus(200);
        $this->get('/laporan?jenis=peserta&periode=2026-12')->assertStatus(200);
        $this->get('/laporan?jenis=bayi_balita&periode=2026-12')->assertStatus(200);
        $this->get('/laporan?jenis=ibu_hamil&periode=2026-12')->assertStatus(200);
        $this->get('/laporan?jenis=lansia&periode=2026-12')->assertStatus(200);
        $this->get('/laporan?jenis=imunisasi&periode=2026-10')->assertStatus(200);

        $pdf = $this->get('/laporan/pdf?jenis=bulanan&periode=2026-12');
        $pdf->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $pdf->headers->get('content-type'));

        $csv = $this->get('/laporan/excel?jenis=bulanan&periode=2026-12');
        $csv->assertStatus(200);
        $this->assertStringContainsString('text/csv', (string) $csv->headers->get('content-type'));
    }

    public function test_all_main_pages_render_and_sync_prevents_duplicates(): void
    {
        $admin = Pengguna::where('username', 'admin')->firstOrFail();
        $this->actingAs($admin);

        $this->get('/pelayanan')->assertStatus(200);
        $this->get('/kegiatan')->assertStatus(200);
        $this->get('/offline-input')->assertStatus(200);
        $this->get('/sinkronisasi-log')->assertStatus(200);
        $this->get('/api/sync/master')->assertStatus(200)->assertJsonPath('status', 'ok');

        $peserta = Peserta::firstOrFail();
        $syncId = (string) Str::uuid();
        $payload = [
            'items' => [[
                'sync_id' => $syncId,
                'local_id' => 'loc-test-1',
                'tipe' => 'kunjungan',
                'perangkat_id' => 'TEST-DEV',
                'payload' => [
                    'id_peserta' => $peserta->id_peserta,
                    'tanggal_kunjungan' => now()->toDateString(),
                    'berat_badan_kg' => 7.8,
                ],
            ]],
        ];

        $this->postJson('/api/sync/push', $payload)
            ->assertStatus(200)
            ->assertJsonPath('results.0.status', 'synced');

        // Push ulang sync_id yang sama -> duplikasi dicegah!
        $this->postJson('/api/sync/push', $payload)
            ->assertStatus(200)
            ->assertJsonPath('results.0.status', 'synced')
            ->assertJsonPath('results.0.duplicate_prevented', true);

        $this->assertSame(1, Kunjungan::where('sync_id', $syncId)->count());
    }
}

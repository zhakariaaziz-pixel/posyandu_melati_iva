<?php

namespace Tests\Feature;

use App\Models\KategoriPeserta;
use App\Models\Kunjungan;
use App\Models\Pengguna;
use App\Models\Peserta;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Tests\TestCase;

class PosyanduAppTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        // Pastikan rate limiter bersih di awal setiap test
        RateLimiter::clear(md5('login|127.0.0.1'));
    }

    public function test_guest_redirected_to_login_with_pelita_branding(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/login')
            ->assertStatus(200)
            ->assertSee('PELITA')
            ->assertSee('Pelayanan Terpadu Posyandu Melati IV A')
            ->assertSee('pelita-logo.jpg');
    }

    public function test_demo_credentials_hidden_outside_local(): void
    {
        // Dalam mode testing (bukan local), kotak akun demo tidak boleh tampil
        $this->get('/login')->assertStatus(200)->assertDontSee('admin12345');
    }

    public function test_admin_and_kader_login_and_role_access(): void
    {
        $this->post('/login', ['username' => 'admin', 'password' => 'admin12345'])
            ->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertStatus(200)->assertSee('Dashboard PELITA');
        $this->get('/pengguna')->assertStatus(200)->assertSee('Edit / Reset');
        $this->get('/audit-log')->assertStatus(200);
        $this->post('/logout')->assertRedirect('/login');

        $this->post('/login', ['username' => 'kader1', 'password' => 'kader12345'])
            ->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertStatus(200);
        $this->get('/peserta')->assertStatus(200)->assertSee('Arsip Nonaktif');
        $this->get('/pengguna')->assertStatus(403)->assertSee('Akses Ditolak');
        $this->get('/audit-log')->assertStatus(403)->assertSee('Akses Ditolak');
        $this->get('/halaman-tidak-ada-xyz')->assertStatus(404)->assertSee('Halaman Tidak Ditemukan');
    }

    public function test_login_rate_limiting(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['username' => 'salah', 'password' => 'salahpass']);
        }
        $this->post('/login', ['username' => 'salah', 'password' => 'salahpass'])
            ->assertStatus(429)
            ->assertSee('Terlalu Banyak Percobaan');
    }

    public function test_admin_can_edit_and_reset_kader_password(): void
    {
        $admin = Pengguna::where('username', 'admin')->firstOrFail();
        $kader = Pengguna::where('username', 'kader2')->firstOrFail();
        $this->actingAs($admin);

        $this->put("/pengguna/{$kader->id_pengguna}", [
            'nama_lengkap' => '[DUMMY] Dewi Updated',
            'peran' => 'kader',
            'jabatan' => 'Kader Senior',
            'no_hp' => '080000000999',
            'password_baru' => 'passwordBaru123',
        ])->assertRedirect()->assertSessionHas('sukses');

        $kader->refresh();
        $this->assertSame('[DUMMY] Dewi Updated', $kader->nama_lengkap);
        $this->assertTrue(Hash::check('passwordBaru123', $kader->password_hash));
    }

    public function test_only_four_categories_exist(): void
    {
        $codes = KategoriPeserta::orderBy('id_kategori')->pluck('kode_kategori')->all();
        $this->assertSame(['BAYI', 'BALITA', 'BUMIL', 'LANSIA'], $codes);
    }

    public function test_peserta_crud_without_nik_soft_delete_archive_and_restore(): void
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

        // Soft delete -> riwayat kunjungan tetap ada & muncul di arsip
        $this->delete("/peserta/{$peserta->id_peserta}")->assertRedirect('/peserta');
        $this->assertSoftDeleted('peserta', ['id_peserta' => $peserta->id_peserta]);
        $this->assertSame(1, Kunjungan::where('id_peserta', $peserta->id_peserta)->count());

        $this->get('/peserta-arsip')->assertStatus(200)->assertSee('[TEST] Bayi Tanpa NIK');

        // Restore dari arsip -> aktif kembali & riwayat tetap utuh
        $this->patch("/peserta-arsip/{$peserta->id_peserta}/restore")
            ->assertRedirect('/peserta-arsip')
            ->assertSessionHas('sukses');

        $peserta->refresh();
        $this->assertNull($peserta->deleted_at);
        $this->assertSame('aktif', $peserta->status_peserta);
        $this->assertSame(1, Kunjungan::where('id_peserta', $peserta->id_peserta)->count());
    }

    public function test_reports_pdf_excel_and_csv_formula_injection_sanitized(): void
    {
        $admin = Pengguna::where('username', 'admin')->firstOrFail();
        $this->actingAs($admin);

        // Buat peserta dengan awalan '=' untuk menguji sanitasi CSV
        Peserta::create([
            'id_kategori_saat_ini' => 4,
            'sync_id' => (string) Str::uuid(),
            'nomor_identitas_peserta' => 'PM4-CSV-TEST',
            'nik' => null,
            'nama_lengkap' => '=SUM(1+1)',
            'jenis_kelamin' => 'L',
            'tanggal_lahir' => '1960-01-01',
            'status_peserta' => 'aktif',
            'created_by' => $admin->id_pengguna,
        ]);

        $this->get('/laporan?jenis=bulanan&periode=2026-12')->assertStatus(200);
        $this->get('/laporan?jenis=peserta&periode=2026-12')->assertStatus(200);
        $this->get('/laporan?jenis=bayi_balita&periode=2026-12')->assertStatus(200);
        $this->get('/laporan?jenis=ibu_hamil&periode=2026-12')->assertStatus(200);
        $this->get('/laporan?jenis=lansia&periode=2026-12')->assertStatus(200);
        $this->get('/laporan?jenis=imunisasi&periode=2026-10')->assertStatus(200);

        $pdf = $this->get('/laporan/pdf?jenis=bulanan&periode=2026-12');
        $pdf->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $pdf->headers->get('content-type'));

        $csv = $this->get('/laporan/excel?jenis=peserta&periode=2026-12');
        $csv->assertStatus(200);
        $this->assertStringContainsString('text/csv', (string) $csv->headers->get('content-type'));
        $content = $csv->streamedContent();
        $this->assertStringContainsString("'=SUM(1+1)", $content);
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

        $this->postJson('/api/sync/push', $payload)
            ->assertStatus(200)
            ->assertJsonPath('results.0.status', 'synced')
            ->assertJsonPath('results.0.duplicate_prevented', true);

        $this->assertSame(1, Kunjungan::where('sync_id', $syncId)->count());
    }
}

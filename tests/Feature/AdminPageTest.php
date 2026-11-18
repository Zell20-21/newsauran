<?php

namespace Tests\Feature;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPageTest extends TestCase
{
    public function test_admin_page_renders_successfully(): void
    {
        $session = $this->adminSession();
        $response = $this->withSession($session)->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('SAURAN');
        $response->assertSee('Kwarcab Bogor 2026');
        $response->assertSee('Verifikasi');
        $response->assertDontSee('Input Data Eviden');
        $response->assertSee('Rekapitulasi Nilai');
        $response->assertSee($session['admin']['name']);
        $response->assertSee('TOTAL NILAI AKHIR');
        $response->assertSee('PROGRES VERIFIKASI');
        $response->assertSee('KELENGKAPAN EVIDEN');
        $response->assertSee('PERINGKAT SEMENTARA');
    }

    public function test_admin_rekapitulasi_tab_renders_successfully(): void
    {
        $response = $this->withSession($this->adminSession())->get('/admin/rekapitulasi');

        $response->assertStatus(200);
        $response->assertSee('Kwarran Bernilai');
        $response->assertSee('Kwarran Rumpin');
        $response->assertSee('Kwarran Babakan Madang');
        $response->assertSee('Kwarran Ciawi');
        $response->assertDontSee('Analisis Radar Profil Kwarran');
        $response->assertSee('Matriks Perolehan Skor');
    }

    public function test_admin_master_data_tab_renders_successfully(): void
    {
        $response = $this->withSession($this->adminSession())->get('/admin/master_data');

        $response->assertStatus(200);
        $response->assertSee('MASTER DATA APLIKASI SAURAN');
        $response->assertSee('BIDANG');
        $response->assertSee('INDIKATOR');
        $response->assertSee('ASESOR');
        $response->assertSee('CONFIG');
        $response->assertSee('Bidang Organisasi');
        $response->assertSee('Bidang Keuangan, Administrasi, dan Sarana');
        $response->assertSee('Penyebaran Informasi');
        $response->assertSee('ENTRY_MODE');
        $response->assertSee('VERIFIKASI_MODE');
        $response->assertSee('adminBaseUrl');
        $response->assertSee('assetBaseUrl');
        $response->assertSee('Ukuran terbaik 400 x 400 px');
        $response->assertSee(':placeholder="String(new Date().getFullYear())"', false);

        $this->travelTo(now()->setYear(2029));
        try {
            $futureRes = $this->withSession($this->adminSession())->get('/admin/master_data');
            $futureRes->assertStatus(200);
            $futureRes->assertSee('placeholder="2029"', false);
            $futureRes->assertDontSee('placeholder="2026"', false);
        } finally {
            $this->travelBack();
        }
    }

    public function test_admin_dashboard_tab_renders_successfully(): void
    {
        $response = $this->withSession($this->adminSession())->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee('NILAI KWARTIR RANTING');
        $response->assertSee('EVALUASI KWARCAB');
        $response->assertSee('KESELURUHAN (100%)');
        $response->assertSee('KEP. KWARNAS 179/2013 (60%)');
        $response->assertSee('PETIK PH2530 (40%)');
    }

    public function test_admin_verifikasi_tab_renders_successfully(): void
    {
        $response = $this->withSession($this->adminSession())->get('/admin/verifikasi');

        $response->assertStatus(200);
        $response->assertDontSee('LEMBAR VERIFIKASI TIM ASESOR');
        $response->assertDontSee('Simpan Semua Nilai Asesor');
        $response->assertSee('KESELURUHAN (100%)');
        $response->assertSee('KEP. KWARNAS 179/2013 (60%)');
        $response->assertSee('PETIK PH2530 (40%)');
        $response->assertSee('Cari indikator');
        $response->assertSee('INDIKATOR PENILAIAN');
        $response->assertSee('NILAI AKHIR');
        $response->assertSee('Verifikasi Nilai Asesor');
    }

    public function test_adminkwarcab_session_renders_in_admin_page(): void
    {
        $response = $this->withSession([
            'user_role' => 'admin',
            'admin' => [
                'username' => 'adminkwarcab',
                'name' => 'Admin Kwarcab',
                'level' => 1,
            ],
        ])->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('Admin Kwarcab');
        $response->assertSee('Admin Kwarcab');
    }

    public function test_admin_portal_redirects_legacy_input_eviden_and_renders_evidence_url(): void
    {
        $redirectRes = $this->withSession($this->adminSession())
            ->get('/admin/input_eviden?kwarran=Kwarran%20Babakan%20Madang');
        $redirectRes->assertRedirect('/admin/verifikasi?kwarran=Kwarran%20Babakan%20Madang');

        $response = $this->withSession($this->adminSession())
            ->get('/admin/verifikasi?kwarran=Kwarran%20Babakan%20Madang');
        $response->assertStatus(200);
        $response->assertSee('desk/eviden');
        $response->assertSee('Penyebaran Informasi');
    }

    public function test_admin_can_save_evidence_and_verification_to_database(): void
    {
        $session = $this->adminSession();

        // 1. Save evidence submission (mandiri mode from admin, volume = 90 * bobot 50% = 45.0)
        $responseEvidence = $this->withSession($session)->postJson(route('desk.eviden'), [
            'tab' => 'ORGANISASI',
            'indicator_id' => 1,
            'val_jum' => 90,
            'val_url' => 'https://drive.google.com/test-admin-evidence-db',
            'val_note' => 'Uji simpan eviden dari panel admin',
            'mode' => 'mandiri',
            'kwarran_id' => 4,
        ]);

        $responseEvidence->assertStatus(200);
        $responseEvidence->assertJson([
            'success' => true,
        ]);

        $this->assertDatabaseHas('app_md_penilaian', [
            'id_instansi' => 4,
            'id_indikator' => 1,
            'url_eviden' => 'https://drive.google.com/test-admin-evidence-db',
            'note_eviden' => 'Uji simpan eviden dari panel admin',
            'jum_nilai0' => 90,
            'val_nilai0' => 45.0,
        ]);

        // 2. Save assessor verification (asesor mode, volume = 100 * bobot 50% = 50.0)
        $responseVerification = $this->withSession($session)->postJson(route('desk.eviden'), [
            'tab' => 'ORGANISASI',
            'indicator_id' => 1,
            'val_jum1' => 100,
            'val_note1' => 'Verifikasi fisik valid dari asesor admin',
            'mode' => 'asesor',
            'kwarran_id' => 4,
        ]);

        $responseVerification->assertStatus(200);
        $responseVerification->assertJson([
            'success' => true,
        ]);

        $this->assertDatabaseHas('app_md_penilaian', [
            'id_instansi' => 4,
            'id_indikator' => 1,
            'jum_nilai1' => 100,
            'val_nilai1' => 50.0,
            'note_asesor' => 'Verifikasi fisik valid dari asesor admin',
        ]);
    }

    public function test_kwarran_cannot_see_panel_admin_in_desk_header(): void
    {
        $response = $this->withSession([
            'user_role' => 'kwarran',
            'kwarran' => [
                'id' => 'kwarran.babakanmadang',
                'id_instansi' => 4,
                'name' => 'Kwarran Babakan Madang',
            ],
        ])->get('/desk');

        $response->assertStatus(200);
        $response->assertDontSee('PANEL ADMIN');
    }

    public function test_kwarran_is_redirected_away_from_admin_page(): void
    {
        $response = $this->withSession([
            'user_role' => 'kwarran',
            'kwarran' => [
                'id' => 'kwarran.babakanmadang',
                'id_instansi' => 4,
                'name' => 'Kwarran Babakan Madang',
            ],
        ])->get('/admin');

        $response->assertRedirect(route('desk'));
        $response->assertSessionHas('toast', 'Akses ke Panel Admin hanya untuk Administrator Kwarcab.');
    }

    public function test_asesor_is_redirected_away_from_admin_page(): void
    {
        $response = $this->withSession($this->asesorSession())->get('/admin');

        $response->assertRedirect(route('desk'));
        $response->assertSessionHas('toast', 'Akses ke Panel Admin hanya untuk Administrator Kwarcab.');
    }

    public function test_unauthenticated_guest_is_redirected_away_from_admin_page(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('login_feedback', [
            'success' => false,
            'message' => 'Silakan masuk sebagai Administrator terlebih dahulu.',
            'role' => 'asesor',
        ]);
    }

    public function test_admin_can_store_bidang_successfully(): void
    {
        $session = $this->adminSession();
        $payload = [
            'name_bidang' => 'Bidang Inovasi Teknologi',
            'code_bidang' => 'INOVASI-TEK',
            'group_bidang' => 'bidang_2',
            'bobot_bidang' => 5.0,
            'order_bidang' => 17,
        ];

        $response = $this->withSession($session)
            ->postJson('/admin/master-data/bidang', $payload);

        $response->assertStatus(201);
        $response->assertJson([
            'success' => true,
            'message' => 'Bidang berhasil ditambahkan.',
            'data' => [
                'name' => 'Bidang Inovasi Teknologi',
                'code' => 'INOVASI-TEK',
                'group' => 'bidang_2',
                'jenis' => '40%',
                'order' => 17,
            ],
        ]);

        $this->assertDatabaseHas('app_md_bidang', [
            'code_bidang' => 'INOVASI-TEK',
            'order_bidang' => 17,
            'group_bidang' => 'bidang_2',
            'flag_del' => 0,
        ]);
    }

    public function test_admin_can_update_bidang_and_order_successfully(): void
    {
        $session = $this->adminSession();
        $payload = [
            'name_bidang' => 'Bidang Organisasi & Tata Laksana',
            'order_bidang' => 99,
            'bobot_bidang' => 12.5,
        ];

        $response = $this->withSession($session)
            ->putJson('/admin/master-data/bidang/1', $payload);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Bidang berhasil diperbarui.',
            'data' => [
                'id' => 1,
                'name' => 'Bidang Organisasi & Tata Laksana',
                'order' => 99,
            ],
        ]);

        $this->assertDatabaseHas('app_md_bidang', [
            'id_bidang' => 1,
            'name_bidang' => 'Bidang Organisasi & Tata Laksana',
            'order_bidang' => 99,
        ]);
    }

    public function test_admin_can_soft_delete_bidang_successfully(): void
    {
        $session = $this->adminSession();

        $response = $this->withSession($session)
            ->deleteJson('/admin/master-data/bidang/2');

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Bidang berhasil dihapus.',
        ]);

        $this->assertDatabaseHas('app_md_bidang', [
            'id_bidang' => 2,
            'flag_del' => 1,
        ]);
    }

    public function test_unauthenticated_or_unauthorized_user_cannot_crud_bidang(): void
    {
        $response = $this->postJson('/admin/master-data/bidang', [
            'name_bidang' => 'Hacker Domain',
            'code_bidang' => 'HACK',
            'group_bidang' => 'bidang_1',
            'bobot_bidang' => 10,
            'order_bidang' => 1,
        ]);

        $response->assertStatus(403);
    }

    public function test_admin_can_store_indikator_successfully(): void
    {
        $session = $this->adminSession();
        $payload = [
            'id_bidang' => 1,
            'name_indikator' => 'Indikator Uji Validitas Dokumen',
            'note_indikator' => 'Surat Keputusan dan Dokumentasi Kegiatan',
            'bobot_indikator' => 25.0,
            'order_indikator' => 99,
        ];

        $response = $this->withSession($session)
            ->postJson('/admin/master-data/indikator', $payload);

        $response->assertStatus(201);
        $response->assertJson([
            'success' => true,
            'message' => 'Indikator berhasil ditambahkan.',
            'data' => [
                'id_bidang' => 1,
                'indikator' => 'Indikator Uji Validitas Dokumen',
                'order' => 99,
            ],
        ]);

        $this->assertDatabaseHas('app_md_indikator', [
            'name_indikator' => 'Indikator Uji Validitas Dokumen',
            'order_indikator' => 99,
            'flag_del' => 0,
        ]);
    }

    public function test_admin_can_update_indikator_and_order_successfully(): void
    {
        $session = $this->adminSession();
        $payload = [
            'name_indikator' => 'Penyebaran Informasi Digital Terpadu',
            'order_indikator' => 45,
            'bobot_indikator' => 75.0,
        ];

        $response = $this->withSession($session)
            ->putJson('/admin/master-data/indikator/1', $payload);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Indikator berhasil diperbarui.',
            'data' => [
                'id' => 1,
                'indikator' => 'Penyebaran Informasi Digital Terpadu',
                'order' => 45,
            ],
        ]);

        $this->assertDatabaseHas('app_md_indikator', [
            'id_indikator' => 1,
            'name_indikator' => 'Penyebaran Informasi Digital Terpadu',
            'order_indikator' => 45,
        ]);
    }

    public function test_admin_can_soft_delete_indikator_successfully(): void
    {
        $session = $this->adminSession();

        $response = $this->withSession($session)
            ->deleteJson('/admin/master-data/indikator/2');

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Indikator berhasil dihapus.',
        ]);

        $this->assertDatabaseHas('app_md_indikator', [
            'id_indikator' => 2,
            'flag_del' => 1,
        ]);
    }

    public function test_admin_can_store_update_and_delete_penugasan_asesor(): void
    {
        $session = $this->adminSession();

        // 1. Store
        $createRes = $this->withSession($session)
            ->postJson('/admin/master-data/penugasan-asesor', [
                'name_tim' => 'Asesor #11',
                'wilayah_tugas' => 'Wilayah Penugasan XI',
                'kwarrans' => 'KWARRAN TEST SATU, DUA',
                'order_penugasan' => 11,
            ]);

        $createRes->assertStatus(201);
        $createRes->assertJson([
            'success' => true,
            'data' => [
                'name' => 'Asesor #11',
                'wilayah' => 'Wilayah Penugasan XI',
                'order' => 11,
            ],
        ]);

        $createdId = $createRes->json('data.id');

        $this->assertDatabaseHas('app_md_penugasan_asesor', [
            'id_penugasan' => $createdId,
            'name_tim' => 'Asesor #11',
            'flag_del' => 0,
        ]);

        // 2. Update
        $updateRes = $this->withSession($session)
            ->putJson("/admin/master-data/penugasan-asesor/{$createdId}", [
                'name_tim' => 'Asesor #11 Updated',
                'wilayah_tugas' => 'Wilayah Penugasan XI Baru',
                'kwarrans' => 'KWARRAN TEST TIGA, EMPAT',
                'order_penugasan' => 12,
            ]);

        $updateRes->assertStatus(200);
        $updateRes->assertJson([
            'success' => true,
            'data' => [
                'id' => $createdId,
                'name' => 'Asesor #11 Updated',
                'order' => 12,
            ],
        ]);

        $this->assertDatabaseHas('app_md_penugasan_asesor', [
            'id_penugasan' => $createdId,
            'name_tim' => 'Asesor #11 Updated',
            'order_penugasan' => 12,
        ]);

        // 3. Delete
        $deleteRes = $this->withSession($session)
            ->deleteJson("/admin/master-data/penugasan-asesor/{$createdId}");

        $deleteRes->assertStatus(200);
        $this->assertDatabaseHas('app_md_penugasan_asesor', [
            'id_penugasan' => $createdId,
            'flag_del' => 1,
        ]);
    }

    public function test_admin_can_store_update_with_photo_and_delete_komisi_asesor(): void
    {
        $session = $this->adminSession();

        // 1. Store
        $createRes = $this->withSession($session)
            ->postJson('/admin/master-data/komisi-asesor', [
                'name_asesor' => 'Drs. Budi Santoso, M.Pd',
                'jab_asesor' => 'Anggota Komisi',
                'note_asesor' => 'Pengembangan Kurikulum Kepramukaan',
                'foto_asesor' => '/images/default-avatar.png',
            ]);

        $createRes->assertStatus(201);
        $createRes->assertJson([
            'success' => true,
            'data' => [
                'name' => 'Drs. Budi Santoso, M.Pd',
                'jabatan' => 'Anggota Komisi',
                'tugas' => 'Pengembangan Kurikulum Kepramukaan',
            ],
        ]);

        $createdId = $createRes->json('data.id');

        $this->assertDatabaseHas('app_md_asesor', [
            'id_asesor' => $createdId,
            'name_asesor' => 'Drs. Budi Santoso, M.Pd',
            'flag_del' => 0,
        ]);

        // 2. Update with simulated uploaded image file
        Storage::fake('public');
        $file = UploadedFile::fake()->image('foto_budi.jpg', 200, 200);

        $updateRes = $this->withSession($session)
            ->withHeaders(['Accept' => 'application/json'])
            ->post("/admin/master-data/komisi-asesor/{$createdId}", [
                '_method' => 'PUT',
                'name_asesor' => 'Dr. Budi Santoso, M.Pd, Ph.D',
                'jab_asesor' => 'Wakil Ketua Komisi',
                'note_asesor' => 'Pengembangan Evaluasi Tingkat Cabang',
                'foto_file' => $file,
            ]);

        $updateRes->assertStatus(200);
        $uploadedFoto = (string) $updateRes->json('data.foto');
        $this->assertStringStartsWith('media/asesor/', $uploadedFoto);

        $mediaRes = $this->get('/'.$uploadedFoto);
        $mediaRes->assertStatus(200);
        $mediaRes->assertHeader('X-Content-Type-Options', 'nosniff');

        $legacyStorageRes = $this->get('/storage/asesor/'.basename($uploadedFoto));
        $legacyStorageRes->assertStatus(200);

        $this->get('/media/asesor/not_an_image.php')->assertStatus(404);
        $this->get('/media/asesor/does_not_exist.jpg')->assertStatus(404);

        $this->assertDatabaseHas('app_md_asesor', [
            'id_asesor' => $createdId,
            'name_asesor' => 'Dr. Budi Santoso, M.Pd, Ph.D',
            'jab_asesor' => 'Wakil Ketua Komisi',
        ]);

        // 3. Delete
        $deleteRes = $this->withSession($session)
            ->deleteJson("/admin/master-data/komisi-asesor/{$createdId}");

        $deleteRes->assertStatus(200);
        $this->assertDatabaseHas('app_md_asesor', [
            'id_asesor' => $createdId,
            'flag_del' => 1,
        ]);
    }

    public function test_komisi_asesor_photo_upload_enforces_5mb_limit(): void
    {
        $session = $this->adminSession();
        Storage::fake('public');

        $validFile = UploadedFile::fake()->create('foto_5mb.jpg', 5120, 'image/jpeg');
        $validRes = $this->withSession($session)
            ->withHeaders(['Accept' => 'application/json'])
            ->post('/admin/master-data/komisi-asesor', [
                'name_asesor' => 'Test Asesor 5MB',
                'jab_asesor' => 'Anggota Komisi',
                'note_asesor' => 'Test Valid Size',
                'foto_file' => $validFile,
            ]);
        $validRes->assertStatus(201);

        $oversizedFile = UploadedFile::fake()->create('foto_6mb.jpg', 6144, 'image/jpeg');
        $oversizedRes = $this->withSession($session)
            ->withHeaders(['Accept' => 'application/json'])
            ->post('/admin/master-data/komisi-asesor', [
                'name_asesor' => 'Test Asesor 6MB',
                'jab_asesor' => 'Anggota Komisi',
                'note_asesor' => 'Test Oversized',
                'foto_file' => $oversizedFile,
            ]);
        $oversizedRes->assertStatus(422);
        $oversizedRes->assertJsonValidationErrors(['foto_file']);
    }

    public function test_admin_can_store_update_and_delete_system_config(): void
    {
        $session = $this->adminSession();

        // 1. Store
        $createRes = $this->withSession($session)
            ->postJson('/admin/master-data/config', [
                'name_config' => 'CUSTOM_NOTE',
                'comt_config' => 'Catatan Tambahan Sistem',
                'value_config' => 'SAURAN 2026',
            ]);

        $createRes->assertStatus(201);
        $createRes->assertJson([
            'success' => true,
            'data' => [
                'code' => 'CUSTOM_NOTE',
                'name' => 'Catatan Tambahan Sistem',
                'value' => 'SAURAN 2026',
            ],
        ]);

        $createdId = $createRes->json('data.id');

        $this->assertDatabaseHas('app_sys_config', [
            'id_config' => $createdId,
            'name_config' => 'CUSTOM_NOTE',
            'flag_del' => 0,
        ]);

        // 2. Update
        $updateRes = $this->withSession($session)
            ->putJson("/admin/master-data/config/{$createdId}", [
                'comt_config' => 'Catatan Sistem Diperbarui',
                'value_config' => 'SAURAN REVISED',
            ]);

        $updateRes->assertStatus(200);
        $this->assertDatabaseHas('app_sys_config', [
            'id_config' => $createdId,
            'comt_config' => 'Catatan Sistem Diperbarui',
            'value_config' => 'SAURAN REVISED',
        ]);

        // 3. Delete
        $deleteRes = $this->withSession($session)
            ->deleteJson("/admin/master-data/config/{$createdId}");

        $deleteRes->assertStatus(200);
        $this->assertDatabaseHas('app_sys_config', [
            'id_config' => $createdId,
            'flag_del' => 1,
        ]);
    }

    public function test_entry_mode_and_verifikasi_mode_controls_evidence_entry_and_scoring(): void
    {
        $adminSession = $this->adminSession();
        $kwarranSession = $this->kwarranSession();
        $asesorSession = $this->asesorSession();
        $targetKwarranId = $this->kwarranId();

        // Find ENTRY_MODE config id
        $entryConfig = DB::table('app_sys_config')->where('name_config', 'ENTRY_MODE')->first();
        $this->assertNotNull($entryConfig);

        $verifConfig = DB::table('app_sys_config')->where('name_config', 'VERIFIKASI_MODE')->first();
        $this->assertNotNull($verifConfig);

        // 1. Set ENTRY_MODE to 0 (Tutup / Kunci)
        $this->withSession($adminSession)
            ->putJson("/admin/master-data/config/{$entryConfig->id_config}", [
                'comt_config' => 'Mode Entry Eviden',
                'value_config' => '0',
            ])
            ->assertStatus(200);

        // Attempting to save mandiri eviden must fail with 422
        $closedEntryRes = $this->withSession($kwarranSession)
            ->postJson(route('desk.eviden'), [
                'tab' => 'organisasi',
                'indicator_id' => 1,
                'volume' => 40,
                'file_link' => 'https://drive.google.com/test',
                'description' => 'Bukti saat mode tutup',
                'mode' => 'mandiri',
            ]);

        $closedEntryRes->assertStatus(422);

        // 2. Set ENTRY_MODE back to 1 (Buka / Aktif)
        $this->withSession($adminSession)
            ->putJson("/admin/master-data/config/{$entryConfig->id_config}", [
                'comt_config' => 'Mode Entry Eviden',
                'value_config' => '1',
            ])
            ->assertStatus(200);

        // Now saving mandiri eviden must succeed
        $openEntryRes = $this->withSession($kwarranSession)
            ->postJson(route('desk.eviden'), [
                'tab' => 'organisasi',
                'indicator_id' => 1,
                'volume' => 40,
                'file_link' => 'https://drive.google.com/test',
                'description' => 'Bukti saat mode buka',
                'mode' => 'mandiri',
            ]);

        $openEntryRes->assertStatus(200);

        // 3. Set VERIFIKASI_MODE to 0 (Tutup / Kunci)
        $this->withSession($adminSession)
            ->putJson("/admin/master-data/config/{$verifConfig->id_config}", [
                'comt_config' => 'Mode Verifikasi Asesor',
                'value_config' => '0',
            ])
            ->assertStatus(200);

        // Attempting to save asesor verification must fail with 422
        $closedVerifRes = $this->withSession($asesorSession)
            ->postJson(route('desk.eviden'), [
                'tab' => 'organisasi',
                'indicator_id' => 1,
                'kwarran_id' => $targetKwarranId,
                'val_jum1' => 42.5,
                'mode' => 'asesor',
            ]);

        $closedVerifRes->assertStatus(422);

        // 4. Set VERIFIKASI_MODE back to 1 (Buka / Aktif)
        $this->withSession($adminSession)
            ->putJson("/admin/master-data/config/{$verifConfig->id_config}", [
                'comt_config' => 'Mode Verifikasi Asesor',
                'value_config' => '1',
            ])
            ->assertStatus(200);

        // Now saving asesor verification must succeed
        $openVerifRes = $this->withSession($asesorSession)
            ->postJson(route('desk.eviden'), [
                'tab' => 'organisasi',
                'indicator_id' => 1,
                'kwarran_id' => $targetKwarranId,
                'val_jum1' => 42.5,
                'mode' => 'asesor',
            ]);

        $openVerifRes->assertStatus(200);
    }
}

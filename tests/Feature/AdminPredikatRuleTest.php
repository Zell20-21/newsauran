<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Support\SauranData;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminPredikatRuleTest extends TestCase
{
    public function test_non_admin_cannot_manage_predikat_rules(): void
    {
        $payload = [
            'name_predikat' => 'Tergiat Khusus',
            'min_nilai' => 90,
            'max_nilai' => 100,
        ];

        $this->postJson('/admin/master-data/predikat', $payload)
            ->assertStatus(403)
            ->assertJson(['success' => false]);

        $this->withSession($this->asesorSession())
            ->postJson('/admin/master-data/predikat', $payload)
            ->assertStatus(403)
            ->assertJson(['success' => false]);

        $this->withSession($this->kwarranSession())
            ->putJson('/admin/master-data/predikat/1', $payload)
            ->assertStatus(403)
            ->assertJson(['success' => false]);

        $this->withSession($this->asesorSession())
            ->deleteJson('/admin/master-data/predikat/1')
            ->assertStatus(403)
            ->assertJson(['success' => false]);
    }

    public function test_admin_can_create_update_and_delete_predikat_rules_and_rejects_overlaps(): void
    {
        $admin = $this->adminSession();

        $page = $this->withSession($admin)->get('/admin/master_data');
        $page->assertOk()
            ->assertSee('PREDIKAT')
            ->assertSee('Tambah Aturan')
            ->assertSee('openCreatePredikatModal', false);

        $masterData = $page->viewData('masterData');
        $this->assertArrayHasKey('predikats', $masterData);
        $this->assertCount(4, $masterData['predikats']);
        $this->assertSame('Tergiat Utama', $masterData['predikats'][0]['name']);

        // Reject empty payload
        $this->withSession($admin)
            ->postJson('/admin/master-data/predikat', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['name_predikat', 'min_nilai']);

        // Reject min_nilai > max_nilai
        $this->withSession($admin)
            ->postJson('/admin/master-data/predikat', [
                'name_predikat' => 'Rentang Terbalik',
                'min_nilai' => 90,
                'max_nilai' => 80,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['max_nilai']);

        // Reject overlapping range with existing Tergiat Utama (85.00 - 100.00)
        $overlapResp = $this->withSession($admin)
            ->postJson('/admin/master-data/predikat', [
                'name_predikat' => 'Predikat Bentrok',
                'min_nilai' => 80,
                'max_nilai' => 90,
            ]);
        $overlapResp->assertStatus(422);
        $this->assertStringContainsString('bentrok', strtolower((string) $overlapResp->json('message')));

        // Reject boundary overlap at exact 100.00
        $this->withSession($admin)
            ->postJson('/admin/master-data/predikat', [
                'name_predikat' => 'Predikat Batas Sama',
                'min_nilai' => 100,
                'max_nilai' => 150,
            ])
            ->assertStatus(422);

        // Create valid rule above 100.00 (no artificial max 100 cap) at 100.01 - 250.00
        $createResp = $this->withSession($admin)
            ->postJson('/admin/master-data/predikat', [
                'name_predikat' => 'Tergiat Paripurna',
                'min_nilai' => 100.01,
                'max_nilai' => 250.00,
                'ket_predikat' => 'Melampaui target standar',
            ]);
        $createResp->assertCreated()
            ->assertJson([
                'success' => true,
                'data' => [
                    'name' => 'Tergiat Paripurna',
                    'min_nilai' => 100.01,
                    'max_nilai' => 250.0,
                    'keterangan' => 'Melampaui target standar',
                ],
            ]);

        $createdId = (int) $createResp->json('data.id');
        $this->assertDatabaseHas('app_md_predikat', [
            'id_predikat' => $createdId,
            'name_predikat' => 'Tergiat Paripurna',
            'flag_del' => 0,
        ]);

        // Update existing rule without false self-overlap, including open-ended max_nilai (null)
        $updateResp = $this->withSession($admin)
            ->putJson("/admin/master-data/predikat/{$createdId}", [
                'name_predikat' => 'Tergiat Paripurna Utama',
                'min_nilai' => 100.01,
                'max_nilai' => null,
                'ket_predikat' => 'Nilai di atas 100',
            ]);
        $updateResp->assertOk()
            ->assertJson([
                'success' => true,
                'data' => [
                    'id' => $createdId,
                    'name' => 'Tergiat Paripurna Utama',
                    'min_nilai' => 100.01,
                    'max_nilai' => null,
                ],
            ]);

        // Soft delete rule
        $this->withSession($admin)
            ->deleteJson("/admin/master-data/predikat/{$createdId}")
            ->assertOk()
            ->assertJson(['success' => true, 'id' => $createdId]);

        $this->assertDatabaseHas('app_md_predikat', [
            'id_predikat' => $createdId,
            'flag_del' => 1,
        ]);
    }

    public function test_dashboard_and_rekapitulasi_evaluate_predikat_purely_by_configured_score_range(): void
    {
        $admin = $this->adminSession();
        $babakanId = $this->kwarranId('kwarran_babakanmadang');
        $ciawiId = $this->kwarranId('kwarran_ciawi');
        $rumpinId = $this->kwarranId('kwarran_rumpin');

        // Bidang 1 has bobot_bidang = 10.00%, so val_nilai1 = 150 -> weighted score = 15.00
        DB::table('app_md_penilaian')->updateOrInsert(
            ['id_periode' => 1, 'id_instansi' => $babakanId, 'id_indikator' => 1],
            [
                'id_bidang' => 1,
                'jum_nilai0' => 100,
                'val_nilai0' => 150,
                'jum_nilai1' => 100,
                'val_nilai1' => 150,
                'url_eviden' => 'https://drive.google.com/babakan',
                'note_eviden' => 'Eviden Babakan',
                'note_asesor' => 'Sah',
                'id_user' => 1,
                'tgl_data' => now(),
                'flag_del' => 0,
            ]
        );

        // Even though Babakan Madang is Rank #1, score 15.00 falls into 0.01 - 54.99 ("Kurang"), NOT "Tergiat Utama"
        $dashBefore = $this->withSession($admin)
            ->getJson('/admin/dashboard/data?score_type=verifikasi&kwartir=Kwarran%20Babakan%20Madang')
            ->assertOk();

        $this->assertEqualsWithDelta(15.0, (float) $dashBefore->json('data.activeProfile.skor_total'), 0.01);
        $this->assertSame(1, $dashBefore->json('data.activeProfile.rank'));
        $this->assertSame('Kurang', $dashBefore->json('data.activeProfile.predikat'));
        $this->assertSame('Kurang', $dashBefore->json('data.activeProfile.predikat_short'));

        // Give both Ciawi (92.00) and Rumpin (88.00) scores inside Tergiat Utama (85.00 - 100.00)
        DB::table('app_md_penilaian')->updateOrInsert(
            ['id_periode' => 1, 'id_instansi' => $ciawiId, 'id_indikator' => 1],
            [
                'id_bidang' => 1,
                'jum_nilai0' => 100,
                'val_nilai0' => 920,
                'jum_nilai1' => 100,
                'val_nilai1' => 920,
                'url_eviden' => 'https://drive.google.com/ciawi',
                'note_eviden' => 'Eviden Ciawi',
                'note_asesor' => 'Sah',
                'id_user' => 1,
                'tgl_data' => now(),
                'flag_del' => 0,
            ]
        );
        DB::table('app_md_penilaian')->updateOrInsert(
            ['id_periode' => 1, 'id_instansi' => $rumpinId, 'id_indikator' => 1],
            [
                'id_bidang' => 1,
                'jum_nilai0' => 100,
                'val_nilai0' => 880,
                'jum_nilai1' => 100,
                'val_nilai1' => 880,
                'url_eviden' => 'https://drive.google.com/rumpin',
                'note_eviden' => 'Eviden Rumpin',
                'note_asesor' => 'Sah',
                'id_user' => 1,
                'tgl_data' => now(),
                'flag_del' => 0,
            ]
        );

        $rekap = $this->withSession($admin)
            ->getJson('/admin/rekapitulasi/data?score_type=verifikasi')
            ->assertOk();

        $rows = collect($rekap->json('leaderboard'))->keyBy('id_instansi');
        $this->assertSame('Tergiat Utama', $rows->get($ciawiId)['predikat']);
        $this->assertSame('Tergiat Utama', $rows->get($rumpinId)['predikat']);
        $zeroRow = $rows->first(fn (array $r): bool => (float) $r['skor_total'] <= 0.0);
        $this->assertSame('Kurang', $zeroRow['predikat']);
        $this->assertTrue($zeroRow['has_predikat']);

        // Now customize the lowest rule (0.00 - 54.99) -> split into 0.01 - 10.00 ("Pembinaan Awal") and 10.01 - 54.99 ("Tergiat Harapan")
        $lowestRuleId = (int) DB::table('app_md_predikat')
            ->where('flag_del', 0)
            ->where('name_predikat', 'Kurang')
            ->value('id_predikat');

        $this->withSession($admin)
            ->putJson("/admin/master-data/predikat/{$lowestRuleId}", [
                'name_predikat' => 'Pembinaan Awal',
                'min_nilai' => 0.01,
                'max_nilai' => 10.00,
                'ket_predikat' => 'Tahap awal',
            ])
            ->assertOk();

        $this->withSession($admin)
            ->postJson('/admin/master-data/predikat', [
                'name_predikat' => 'Tergiat Harapan',
                'min_nilai' => 10.01,
                'max_nilai' => 54.99,
                'ket_predikat' => 'Menuju pratama',
            ])
            ->assertCreated();

        // When no rule covers 0.00 anymore, a 0.00 Kwarran has has_predikat = false and predikat = Belum Dinilai
        $rekapWithoutZeroRule = $this->withSession($admin)
            ->getJson('/admin/rekapitulasi/data?score_type=verifikasi')
            ->assertOk();
        $zeroRowAfter = collect($rekapWithoutZeroRule->json('leaderboard'))
            ->first(fn (array $r): bool => (float) $r['skor_total'] <= 0.0);
        $this->assertFalse($zeroRowAfter['has_predikat']);
        $this->assertSame('Belum Dinilai', $zeroRowAfter['predikat']);

        // Babakan Madang (15.00) must immediately reflect "Tergiat Harapan" in Dashboard, Rekapitulasi, and SSR /admin
        $dashAfter = $this->withSession($admin)
            ->getJson('/admin/dashboard/data?score_type=verifikasi&kwartir=Kwarran%20Babakan%20Madang')
            ->assertOk();
        $this->assertSame('Tergiat Harapan', $dashAfter->json('data.activeProfile.predikat'));

        $adminSsr = $this->withSession($admin)->get('/admin?kwarran=Kwarran%20Babakan%20Madang');
        $adminSsr->assertOk();
        $ssrActive = $adminSsr->viewData('activeKwarran');
        $this->assertSame('Tergiat Harapan', $ssrActive['predikat']);
    }

    public function test_admin_verifikasi_tracks_three_states_belum_isi_belum_lengkap_and_lengkap(): void
    {
        $admin = $this->adminSession();
        $babakanId = $this->kwarranId('kwarran_babakanmadang');

        // Indicator 1: Mandiri filled + URL present, Asesor NOT filled -> Belum Lengkap
        DB::table('app_md_penilaian')->updateOrInsert(
            ['id_periode' => 1, 'id_instansi' => $babakanId, 'id_indikator' => 1],
            [
                'id_bidang' => 1,
                'jum_nilai0' => 100,
                'val_nilai0' => 50,
                'jum_nilai1' => 0,
                'val_nilai1' => 0,
                'url_eviden' => 'https://drive.google.com/mandiri-only',
                'note_eviden' => 'Sudah diajukan ranting',
                'note_asesor' => '',
                'id_user' => 1,
                'tgl_data' => now(),
                'flag_del' => 0,
            ]
        );

        // Indicator 2: Mandiri filled + URL present AND Asesor filled -> Lengkap
        DB::table('app_md_penilaian')->updateOrInsert(
            ['id_periode' => 1, 'id_instansi' => $babakanId, 'id_indikator' => 2],
            [
                'id_bidang' => 1,
                'jum_nilai0' => 100,
                'val_nilai0' => 50,
                'jum_nilai1' => 80,
                'val_nilai1' => 40,
                'url_eviden' => 'https://drive.google.com/verified',
                'note_eviden' => 'Lengkap ranting',
                'note_asesor' => 'Terverifikasi asesor',
                'id_user' => 1,
                'tgl_data' => now(),
                'flag_del' => 0,
            ]
        );

        // Indicator 3 remains completely untouched -> Belum Isi
        $res = $this->withSession($admin)->get('/admin/verifikasi?kwarran=Kwarran%20Babakan%20Madang');
        $res->assertOk();
        $res->assertSee("formatVolume(activeVerificationItem?.bobot || 0) + '%'", false);
        $res->assertSee("formatVolume(ind.bobot) + '%", false);
        $res->assertDontSee('modalVolAsesor = 50', false);
        $res->assertDontSee('modalVolAsesor = 100', false);

        $indicators = collect($res->viewData('indicators'))->keyBy('id_indikator');

        $this->assertSame('belum_lengkap', $indicators->get(1)['status']);
        $this->assertSame('Belum Lengkap', $indicators->get(1)['status_label']);

        $this->assertSame('lengkap', $indicators->get(2)['status']);
        $this->assertSame('Lengkap', $indicators->get(2)['status_label']);

        $this->assertSame('belum_isi', $indicators->get(3)['status']);
        $this->assertSame('Belum Isi', $indicators->get(3)['status_label']);
    }

    public function test_bobot_bidang_and_indikator_trim_unnecessary_trailing_zeros_across_surfaces(): void
    {
        $this->assertSame('10', SauranData::formatWeight(10.0));
        $this->assertSame('4', SauranData::formatWeight(4.0));
        $this->assertSame('2.5', SauranData::formatWeight(2.50));
        $this->assertSame('2.75', SauranData::formatWeight(2.75));
        $this->assertSame('0', SauranData::formatWeight(0.0));

        $admin = $this->adminSession();

        $masterPage = $this->withSession($admin)->get('/admin/master_data');
        $masterPage->assertOk();
        $masterPage->assertDontSee('10.0%');
        $masterPage->assertDontSee('15.0%');
        $masterPage->assertDontSee('4.0%');

        $masterData = $masterPage->viewData('masterData');
        $bidangsByCode = collect($masterData['bidangs'])->keyBy('code');
        $this->assertSame('10', $bidangsByCode->get('ORGANISASI')['bobot']);
        $this->assertSame('15', $bidangsByCode->get('PRAMUKA')['bobot']);
        if ($bidangsByCode->has('PRAMUKA-GARUDA')) {
            $this->assertSame('4', $bidangsByCode->get('PRAMUKA-GARUDA')['bobot']);
        }
        if ($bidangsByCode->has('PEMBINA-PELATIH')) {
            $this->assertSame('2.5', $bidangsByCode->get('PEMBINA-PELATIH')['bobot']);
        }

        foreach ($masterData['indikators'] as $ind) {
            $this->assertDoesNotMatchRegularExpression('/\.00$/', (string) $ind['bobot']);
        }

        $deskPage = $this->withSession($this->kwarranSession())->get('/desk');
        $deskPage->assertOk();
        $deskPage->assertSee('formatVolume(scopedMaxWeight)', false);
        $deskPage->assertDontSee('formatScore(scopedMaxWeight)', false);
        $deskPage->assertDontSee('formatScore(currentCategoryWeight)', false);

        $deskCategories = collect($deskPage->viewData('categories'))->keyBy('id');
        $this->assertSame('10%', $deskCategories->get('organisasi')['weight_label']);
        $this->assertStringContainsString('(Bobot = 10%)', $deskCategories->get('organisasi')['subtitle']);
        if ($deskCategories->has('petik_pembina')) {
            $this->assertSame('2.5%', $deskCategories->get('petik_pembina')['weight_label']);
            $this->assertStringContainsString('(Bobot = 2.5%)', $deskCategories->get('petik_pembina')['subtitle']);
        }
    }
}

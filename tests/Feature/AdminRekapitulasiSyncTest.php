<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminRekapitulasiSyncTest extends TestCase
{
    public function test_rekapitulasi_endpoint_syncs_with_dashboard_score_type_and_period(): void
    {
        $admin = $this->adminSession();
        $kwarranRumpinId = $this->kwarranId('kwarran_rumpin');

        // Give Kwarran Rumpin self-evaluation score (mandiri) on indicator 1 without asesor verification
        DB::table('app_md_penilaian')->updateOrInsert(
            [
                'id_periode' => 1,
                'id_instansi' => $kwarranRumpinId,
                'id_indikator' => 1,
            ],
            [
                'id_bidang' => 1,
                'jum_nilai0' => 100,
                'val_nilai0' => 2.5,
                'jum_nilai1' => 0,
                'val_nilai1' => 0,
                'url_eviden' => 'https://drive.google.com/drive/folders/test-sync',
                'note_eviden' => 'Mandiri terisi, belum verifikasi',
                'id_user' => 1,
                'tgl_data' => now()->format('Y-m-d H:i:s'),
                'flag_del' => 0,
            ]
        );

        // Fetch Rekapitulasi in 'mandiri' mode and Dashboard in 'mandiri' mode
        $rekapMandiri = $this->withSession($admin)
            ->getJson('/admin/rekapitulasi/data?score_type=mandiri&kwarran=Kwarran%20Rumpin');
        $rekapMandiri->assertOk()
            ->assertJson([
                'success' => true,
                'scoreType' => 'mandiri',
            ]);

        $dashMandiri = $this->withSession($admin)
            ->getJson('/admin/dashboard/data?score_type=mandiri&kwartir=Kwarran%20Rumpin');
        $dashMandiri->assertOk();

        $rekapActiveMandiri = $rekapMandiri->json('active_kwarran');
        $dashActiveMandiri = $dashMandiri->json('data.activeProfile');

        $this->assertEqualsWithDelta((float) $dashActiveMandiri['skor_total'], (float) $rekapActiveMandiri['skor_total'], 0.001);
        $this->assertSame($dashActiveMandiri['predikat'], $rekapActiveMandiri['predikat']);
        $this->assertArrayHasKey('subtotal_bidang_1_mandiri', $rekapActiveMandiri);
        $this->assertArrayHasKey('subtotal_bidang_2_mandiri', $rekapActiveMandiri);
        $this->assertArrayHasKey('skor_verifikasi', $rekapActiveMandiri);

        // Switching to 'verifikasi' updates both response and session
        $rekapVerif = $this->withSession($admin)
            ->getJson('/admin/rekapitulasi/data?score_type=verifikasi&kwarran=Kwarran%20Rumpin');
        $rekapVerif->assertOk()
            ->assertJson([
                'success' => true,
                'scoreType' => 'verifikasi',
            ]);

        $this->assertSame('verifikasi', session('admin_dashboard_score_type'));
        $rekapActiveVerif = $rekapVerif->json('active_kwarran');
        $this->assertGreaterThan((float) $rekapActiveVerif['skor_total'], (float) $rekapActiveMandiri['skor_total']);
    }

    public function test_rekapitulasi_view_displays_synced_controls_and_aggregate_strip(): void
    {
        $response = $this->withSession($this->adminSession())->get('/admin/rekapitulasi');

        $response->assertOk();
        $response->assertSee('Kwarran Bernilai');
        $response->assertSee('Verifikasi Tuntas');
        $response->assertSee('Rata-rata Kwarcab');
        $response->assertSee('Peringkat #1');
        $response->assertDontSee('Peringkat Teratas Kwartir Ranting');
        $response->assertSee("setDashboardScoreType('verifikasi')", false);
        $response->assertSee("setDashboardScoreType('mandiri')", false);
        $response->assertSee('setDashboardPeriod', false);
        $response->assertSee('rekapWilayahFilter', false);
        $response->assertSee("switchKwarran(item.name, 'verifikasi')", false);
    }
}

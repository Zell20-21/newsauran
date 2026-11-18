<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AsesorDashboardLeaderboardTest extends TestCase
{
    public function test_scoped_asesor_sees_only_assigned_kwarrans_in_left_leaderboard_without_bar_chart(): void
    {
        $asesor1 = DB::table('app_md_user')->where('login_user', 'sauran.asesor1')->firstOrFail();
        $babakanId = $this->kwarranId('kwarran_babakanmadang');
        $bojongId = $this->kwarranId('kwarran_bojonggede');
        $cibinongId = $this->kwarranId('kwarran_cibinong');

        // Score Babakan Madang (in Wilayah I = 15.00), Bojong Gede (in Wilayah I = 90.00), and Cibinong (out of Wilayah I = 95.00)
        foreach ([$babakanId => 150, $bojongId => 900, $cibinongId => 950] as $instId => $rawPts) {
            DB::table('app_md_penilaian')->updateOrInsert(
                ['id_periode' => 1, 'id_instansi' => $instId, 'id_indikator' => 1],
                [
                    'id_bidang' => 1,
                    'jum_nilai0' => 100,
                    'val_nilai0' => $rawPts,
                    'jum_nilai1' => 100,
                    'val_nilai1' => $rawPts,
                    'url_eviden' => 'https://drive.google.com/eviden-'.$instId,
                    'note_eviden' => 'Lengkap',
                    'note_asesor' => 'Terverifikasi',
                    'id_user' => 1,
                    'tgl_data' => now(),
                    'flag_del' => 0,
                ]
            );
        }

        $session = [
            'user_role' => 'asesor',
            'asesor' => [
                'id' => (int) $asesor1->id_user,
                'username' => (string) $asesor1->login_user,
                'name' => (string) $asesor1->name_user,
                'level' => (int) $asesor1->level_user,
            ],
        ];

        $res = $this->withSession($session)->get('/desk');
        $res->assertOk();
        $res->assertDontSee('id="barChartCanvas"', false);
        $res->assertSee('sortedAsesorLeaderboard', false);
        $res->assertSee('Wilayah Penugasan');
        $res->assertSee('Predikat : ');

        $adminDash = $this->withSession($this->adminSession())->get('/admin/dashboard');
        $adminDash->assertOk();
        $adminDash->assertSee('Predikat : ');

        $leaderboard = $res->viewData('asesorLeaderboard');
        $this->assertIsArray($leaderboard);
        $this->assertCount(4, $leaderboard);

        $returnedIds = array_column($leaderboard, 'id_instansi');
        $this->assertContains($babakanId, $returnedIds);
        $this->assertContains($bojongId, $returnedIds);
        $this->assertNotContains($cibinongId, $returnedIds);

        // Ranked by score within the territory: Bojong Gede (90.00 -> Tergiat Utama) is #1
        $this->assertSame($bojongId, $leaderboard[0]['id_instansi']);
        $this->assertEqualsWithDelta(90.0, (float) $leaderboard[0]['skor_akhir'], 0.01);
        $this->assertSame('Tergiat Utama', $leaderboard[0]['predikat_akhir']);
        $this->assertTrue($leaderboard[0]['has_predikat_akhir']);

        // JSON response for period switch also returns scoped asesorLeaderboard
        $jsonRes = $this->withSession($session)->getJson('/desk?periode=2026');
        $jsonRes->assertOk()
            ->assertJsonCount(4, 'data.asesorLeaderboard');
    }

    public function test_kwarran_role_keeps_single_bar_chart_and_receives_empty_asesor_leaderboard(): void
    {
        $res = $this->withSession($this->kwarranSession('kwarran_babakanmadang'))->get('/desk');
        $res->assertOk();
        $res->assertSee('id="barChartCanvas"', false);
        $res->assertDontSee('sortedAsesorLeaderboard', false);
        $this->assertSame([], $res->viewData('asesorLeaderboard'));
    }
}

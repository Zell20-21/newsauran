<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminLogicUatTest extends TestCase
{
    public function test_admin_can_save_all_16_bidangs_for_both_id_slugs_and_codes(): void
    {
        $kwarranId = $this->kwarranId('kwarran_babakanmadang');
        $session = $this->adminSession();

        $adminResponse = $this->withSession($session)->get('/admin/verifikasi');
        $adminResponse->assertStatus(200);

        $categories = $adminResponse->viewData('categories');
        $this->assertCount(16, $categories);

        foreach ($categories as $index => $category) {
            $driveUrl = "https://drive.google.com/uat-cat-{$index}";
            $mandiriNote = "Catatan mandiri {$category['id']}";
            $maxPoints = (float) DB::table('app_md_indikator')
                ->where('id_bidang', $category['id_bidang'])
                ->where('order_indikator', 1)
                ->where('flag_del', 0)
                ->value('bobot_indikator');
            $mandiriVolume = 80;
            $asesorVolume = 90;
            $expectedMandiriPoints = round($maxPoints * ($mandiriVolume / 100.0), 2);
            $expectedAsesorPoints = round($maxPoints * ($asesorVolume / 100.0), 2);

            // Test saving via category slug (e.g. bidang_4, bidang_5, petik_abdimas)
            $mandiriResponse = $this->withSession($session)->postJson(route('desk.eviden'), [
                'tab' => $category['id'],
                'indicator_id' => 1,
                'val_jum' => $mandiriVolume,
                'val_url' => $driveUrl,
                'val_note' => $mandiriNote,
                'mode' => 'mandiri',
                'kwarran_id' => $kwarranId,
            ]);

            $mandiriResponse->assertStatus(200)->assertJson(['success' => true]);

            // Test saving via category code_bidang (e.g. PRAMUKA, DIKLAT, ABDIMAS, SINERGITAS, INFO-DIGITAL, FORUM-PEMBINA, DKR)
            $asesorNote = "Verifikasi asesor {$category['code']}";
            $asesorResponse = $this->withSession($session)->postJson(route('desk.eviden'), [
                'tab' => $category['code'],
                'indicator_id' => 1,
                'val_jum1' => $asesorVolume,
                'val_note1' => $asesorNote,
                'mode' => 'asesor',
                'kwarran_id' => $kwarranId,
            ]);

            $asesorResponse->assertStatus(200)->assertJson(['success' => true]);

            $this->assertDatabaseHas('app_md_penilaian', [
                'id_instansi' => $kwarranId,
                'id_bidang' => $category['id_bidang'],
                'jum_nilai0' => $mandiriVolume,
                'val_nilai0' => $expectedMandiriPoints,
                'url_eviden' => $driveUrl,
                'note_eviden' => $mandiriNote,
                'jum_nilai1' => $asesorVolume,
                'val_nilai1' => $expectedAsesorPoints,
                'note_asesor' => $asesorNote,
            ]);
        }
    }

    public function test_admin_leaderboard_stat_cards_and_top3_reflect_real_database_scores_matching_desk(): void
    {
        $ciawiId = $this->kwarranId('kwarran_ciawi');
        $babakanId = $this->kwarranId('kwarran_babakanmadang');
        $rumpinId = $this->kwarranId('kwarran_rumpin');

        // Give Kwarran Ciawi full score across Organisasi (bidang 1 = 10%) and Pramuka Garuda (bidang 6 = 4%)
        $orgIndicators = DB::table('app_md_indikator')->where('id_bidang', 1)->where('flag_del', 0)->get();
        foreach ($orgIndicators as $ind) {
            DB::table('app_md_penilaian')->insert([
                'id_periode' => 1,
                'id_instansi' => $ciawiId,
                'id_bidang' => 1,
                'id_indikator' => $ind->id_indikator,
                'url_eviden' => 'https://drive.google.com/ciawi-org',
                'note_eviden' => 'Lengkap',
                'jum_nilai0' => 100,
                'val_nilai0' => (float) $ind->bobot_indikator,
                'jum_nilai1' => 100,
                'val_nilai1' => (float) $ind->bobot_indikator,
                'note_asesor' => 'Sah Berita Acara',
                'id_user' => 1,
                'tgl_data' => now(),
                'flag_del' => 0,
            ]);
        }

        $garudaIndicators = DB::table('app_md_indikator')->where('id_bidang', 6)->where('flag_del', 0)->get();
        foreach ($garudaIndicators as $ind) {
            DB::table('app_md_penilaian')->insert([
                'id_periode' => 1,
                'id_instansi' => $ciawiId,
                'id_bidang' => 6,
                'id_indikator' => $ind->id_indikator,
                'url_eviden' => 'https://drive.google.com/ciawi-garuda',
                'note_eviden' => 'Lengkap',
                'jum_nilai0' => 100,
                'val_nilai0' => (float) $ind->bobot_indikator,
                'jum_nilai1' => 50,
                'val_nilai1' => round((float) $ind->bobot_indikator * 0.5, 2),
                'note_asesor' => 'Terverifikasi 50%',
                'id_user' => 1,
                'tgl_data' => now(),
                'flag_del' => 0,
            ]);
        }

        // Give Babakan Madang lower score in Organisasi (50% of Ciawi = 162.50), and Garuda at 100% (9.60)
        foreach ($garudaIndicators as $ind) {
            DB::table('app_md_penilaian')->insert([
                'id_periode' => 1,
                'id_instansi' => $babakanId,
                'id_bidang' => 6,
                'id_indikator' => $ind->id_indikator,
                'url_eviden' => 'https://drive.google.com/bm-garuda',
                'note_eviden' => 'Lengkap',
                'jum_nilai0' => 100,
                'val_nilai0' => (float) $ind->bobot_indikator,
                'jum_nilai1' => 100,
                'val_nilai1' => (float) $ind->bobot_indikator,
                'note_asesor' => 'Terverifikasi penuh',
                'id_user' => 1,
                'tgl_data' => now(),
                'flag_del' => 0,
            ]);
        }

        foreach ($orgIndicators as $ind) {
            DB::table('app_md_penilaian')->insert([
                'id_periode' => 1,
                'id_instansi' => $babakanId,
                'id_bidang' => 1,
                'id_indikator' => $ind->id_indikator,
                'url_eviden' => 'https://drive.google.com/bm-org',
                'note_eviden' => 'Sebagian',
                'jum_nilai0' => 50,
                'val_nilai0' => round((float) $ind->bobot_indikator * 0.5, 2),
                'jum_nilai1' => 50,
                'val_nilai1' => round((float) $ind->bobot_indikator * 0.5, 2),
                'note_asesor' => 'Terverifikasi 50%',
                'id_user' => 1,
                'tgl_data' => now(),
                'flag_del' => 0,
            ]);
        }

        // Compare Admin calculation against Desk calculation (Single Source of Truth: Nilai Akhir = Jumlah Nilai * Bobot Bidang %)
        $orgTotalBobot = (float) $orgIndicators->sum('bobot_indikator');
        $garudaTotalBobot = (float) $garudaIndicators->sum('bobot_indikator');
        $expectedCiawiOrg = round($orgTotalBobot * 0.10, 2);
        $expectedCiawiGaruda = round(($garudaTotalBobot * 0.5) * 0.04, 2);
        $expectedCiawiScore = round($expectedCiawiOrg + $expectedCiawiGaruda, 2);
        $expectedBabakanScore = round((($orgTotalBobot * 0.5) * 0.10) + ($garudaTotalBobot * 0.04), 2);

        $deskCiawiResponse = $this->withSession($this->asesorSession())
            ->get('/desk?kwarran=kwarran_ciawi&cmode=2026_final');
        $deskCiawiResponse->assertStatus(200);
        $deskScores = $deskCiawiResponse->viewData('initialCategoryScores');
        $expectedCiawiTotal = round(array_sum($deskScores), 2);
        $this->assertEqualsWithDelta($expectedCiawiScore, $expectedCiawiTotal, 0.01);

        $adminCiawiResponse = $this->withSession($this->adminSession())
            ->get('/admin/dashboard?kwarran=Kwarran%20Ciawi');
        $adminCiawiResponse->assertStatus(200);

        $leaderboard = $adminCiawiResponse->viewData('leaderboard');
        $activeKwarran = $adminCiawiResponse->viewData('activeKwarran');
        $top3 = $adminCiawiResponse->viewData('top3');
        $statCards = $adminCiawiResponse->viewData('statCards');

        // Rank 1 must be Ciawi, Rank 2 Babakan Madang, Rumpin must be 0.00
        $this->assertSame('Kwarran Ciawi', $leaderboard[0]['name']);
        $this->assertSame(1, $leaderboard[0]['rank']);
        $this->assertEqualsWithDelta($expectedCiawiTotal, $leaderboard[0]['skor_total'], 0.01);

        $this->assertSame('Kwarran Babakan Madang', $leaderboard[1]['name']);
        $this->assertEqualsWithDelta($expectedBabakanScore, $leaderboard[1]['skor_total'], 0.01);

        $rumpinRow = collect($leaderboard)->firstWhere('id_instansi', $rumpinId);
        $this->assertNotNull($rumpinRow);
        $this->assertEqualsWithDelta(0.00, $rumpinRow['skor_total'], 0.01);

        // Top 3 must reflect true Rank 1 & Rank 2
        $this->assertSame('Kwarran Ciawi', $top3['rank1']['name']);
        $this->assertSame('Kwarran Babakan Madang', $top3['rank2']['name']);

        // Active Kwarran & Stat cards must reflect exact Ciawi scores
        $this->assertEqualsWithDelta($expectedCiawiOrg, $activeKwarran['scores']['organisasi'], 0.01);
        $this->assertEqualsWithDelta($expectedCiawiGaruda, $activeKwarran['scores']['petik_garuda'], 0.01);
        $this->assertEqualsWithDelta($expectedCiawiTotal, $activeKwarran['skor_total'], 0.01);
        $this->assertSame(number_format($expectedCiawiScore, 2, '.', ''), $statCards['skor']['current']);

        // Verify live score updates after mutating an indicator via Admin API
        $this->withSession($this->adminSession())->postJson(route('desk.eviden'), [
            'tab' => 'KEU-ADM-SAR',
            'indicator_id' => 1,
            'val_jum1' => 100,
            'val_note1' => 'Update nilai keuangan',
            'mode' => 'asesor',
            'kwarran_id' => $ciawiId,
        ])->assertOk();

        $updatedAdminResponse = $this->withSession($this->adminSession())
            ->get('/admin/dashboard?kwarran=Kwarran%20Ciawi');
        $updatedActive = $updatedAdminResponse->viewData('activeKwarran');
        $this->assertGreaterThan($expectedCiawiScore, $updatedActive['skor_total']);
        $this->assertGreaterThan(0.00, $updatedActive['scores']['keuangan']);
    }

    public function test_admin_kwarran_exact_lookup_distinguishes_parung_from_parung_panjang(): void
    {
        $parungPanjangId = $this->kwarranId('kwarran_parungpanjang');
        $firstOrgInd = DB::table('app_md_indikator')->where('id_bidang', 1)->where('flag_del', 0)->first();

        // Give Parung Panjang a score so it precedes Parung in the sorted leaderboard
        DB::table('app_md_penilaian')->insert([
            'id_periode' => 1,
            'id_instansi' => $parungPanjangId,
            'id_bidang' => 1,
            'id_indikator' => $firstOrgInd->id_indikator,
            'url_eviden' => 'https://drive.google.com/pp',
            'note_eviden' => 'Lengkap',
            'jum_nilai0' => 100,
            'val_nilai0' => (float) $firstOrgInd->bobot_indikator,
            'jum_nilai1' => 100,
            'val_nilai1' => (float) $firstOrgInd->bobot_indikator,
            'note_asesor' => 'Sah',
            'id_user' => 1,
            'tgl_data' => now(),
            'flag_del' => 0,
        ]);

        $response = $this->withSession($this->adminSession())
            ->get('/admin/dashboard?kwarran=Kwarran%20Parung');

        $response->assertStatus(200);
        $activeKwarran = $response->viewData('activeKwarran');
        $this->assertSame('Kwarran Parung', $activeKwarran['name']);
    }

    public function test_admin_master_data_exposes_real_bidang_names_for_all_165_indicators_and_db_configs(): void
    {
        if (! Schema::hasTable('app_sys_config')) {
            Schema::create('app_sys_config', function (Blueprint $table): void {
                $table->integer('id_config')->primary();
                $table->string('name_config', 50);
                $table->string('value_config', 255);
                $table->string('comt_config', 255)->nullable();
                $table->string('id_user', 10)->nullable();
                $table->dateTime('tgl_data')->nullable();
                $table->unsignedTinyInteger('flag_del')->default(0);
            });
        }

        DB::table('app_sys_config')->upsert([
            [
                'id_config' => 1,
                'name_config' => 'ENTRY_MODE',
                'value_config' => '0',
                'comt_config' => 'Mode Entry Eviden',
                'id_user' => '1',
                'tgl_data' => now(),
                'flag_del' => 0,
            ],
            [
                'id_config' => 2,
                'name_config' => 'VERIFIKASI_MODE',
                'value_config' => '1',
                'comt_config' => 'Mode Verifikasi Asesor',
                'id_user' => '1',
                'tgl_data' => now(),
                'flag_del' => 0,
            ],
        ], ['id_config'], ['value_config', 'comt_config', 'id_user', 'tgl_data', 'flag_del']);

        $response = $this->withSession($this->adminSession())->get('/admin/master_data');
        $response->assertStatus(200);

        $masterData = $response->viewData('masterData');
        $this->assertCount(165, $masterData['indikators']);

        foreach ($masterData['indikators'] as $ind) {
            $this->assertNotSame('Bidang Penilaian', $ind['bidang'], "Indicator '{$ind['indikator']}' still fell back to generic 'Bidang Penilaian'.");
        }

        $bidangsShown = collect($masterData['indikators'])->pluck('bidang')->unique()->all();
        $this->assertContains('Bidang Kegiatan Kepramukaan dan Satuan Karya', $bidangsShown);
        $this->assertContains('Capaian Pramuka Garuda', $bidangsShown);

        $entryConfig = collect($masterData['configs'])->firstWhere('code', 'ENTRY_MODE');
        $this->assertNotNull($entryConfig);
        $this->assertSame('0', $entryConfig['value']);
    }

    public function test_admin_rekapitulasi_renders_accurate_weights_petik_column_and_fixed_redirect(): void
    {
        $response = $this->withSession($this->adminSession())->get('/admin/rekapitulasi');

        $response->assertStatus(200);
        $response->assertSee('KWARNAS (60%)');
        $response->assertSee('PETIK (40%)');
        $response->assertSee('TOTAL NILAI AKHIR');
        $response->assertDontSee('KEU-ADM (25%)');
        $response->assertDontSee('HUMAS (20%)');
        $response->assertSee("switchKwarran(item.name, 'verifikasi')", false);
    }

    public function test_master_data_changes_dynamically_propagate_to_kwarran_asesor_and_dashboard_views(): void
    {
        $admin = $this->adminSession();
        $kwarran = $this->kwarranSession('kwarran_babakanmadang');
        $asesor = $this->asesorSession();

        // 1. Admin updates Bidang 1 (Name & Bobot) in Master Data
        $updateBidangRes = $this->withSession($admin)->putJson('/admin/master-data/bidang/1', [
            'name_bidang' => 'Bidang Organisasi Dinamis',
            'code_bidang' => 'ORGANISASI',
            'group_bidang' => 'bidang_1',
            'bobot_bidang' => 12.5,
            'order_bidang' => 1,
        ]);
        $updateBidangRes->assertStatus(200)->assertJson(['success' => true]);

        // Verify Kwarran desk view reflects updated bidang name and weight
        $kwarranDeskRes = $this->withSession($kwarran)->get('/desk?cform=entry_eviden');
        $kwarranDeskRes->assertStatus(200);
        $kwarranCategories = $kwarranDeskRes->viewData('categories');
        $cat1 = collect($kwarranCategories)->firstWhere('id', 'organisasi');
        $this->assertNotNull($cat1);
        $this->assertSame('Bidang Organisasi Dinamis', $cat1['full_name']);
        $this->assertEquals(12.5, $cat1['weight']);

        // Verify Asesor desk view also reflects updated bidang name and weight
        $asesorDeskRes = $this->withSession($asesor)->get('/desk?cform=entry_eviden');
        $asesorDeskRes->assertStatus(200);
        $asesorCategories = $asesorDeskRes->viewData('categories');
        $cat1Asesor = collect($asesorCategories)->firstWhere('id', 'organisasi');
        $this->assertSame('Bidang Organisasi Dinamis', $cat1Asesor['full_name']);
        $this->assertEquals(12.5, $cat1Asesor['weight']);

        // Verify Public Landing Page reflects updated bidang name and weight
        $homeRes = $this->get('/');
        $homeRes->assertStatus(200);
        $homeCategories = $homeRes->viewData('categories');
        $homeCat1 = collect($homeCategories)->firstWhere('tab_name', 'ORGANISASI');
        $this->assertSame('Bidang Organisasi Dinamis', $homeCat1['name']);
        $this->assertEquals(12.5, $homeCat1['weight']);

        // 2. Admin updates Indikator in Master Data
        $updateIndRes = $this->withSession($admin)->putJson('/admin/master-data/indikator/1', [
            'name_indikator' => 'Indikator Organisasi Terupdate UAT',
            'note_indikator' => 'Eviden Berkas Terupdate UAT',
            'bobot_indikator' => 55.0,
            'order_indikator' => 1,
        ]);
        $updateIndRes->assertStatus(200)->assertJson(['success' => true]);

        // Verify Kwarran desk evidenData has the updated indicator name and note
        $kwarranDeskRes2 = $this->withSession($kwarran)->get('/desk?cform=entry_eviden');
        $evidenData = $kwarranDeskRes2->viewData('evidenData');
        $ind1 = collect($evidenData['organisasi'])->firstWhere('id_indikator', 1);
        $this->assertNotNull($ind1);
        $this->assertSame('Indikator Organisasi Terupdate UAT', $ind1['indikator']);
        $this->assertSame('Eviden Berkas Terupdate UAT', $ind1['eviden_desc']);

        // 3. Admin updates Config TH_PERIODE
        $updateConfigRes = $this->withSession($admin)->putJson('/admin/master-data/config/3', [
            'name_config' => 'TH_PERIODE',
            'comt_config' => 'Tahun Periode Evaluasi',
            'value_config' => '2028',
        ]);
        $updateConfigRes->assertStatus(200)->assertJson(['success' => true]);

        // Verify desk views and landing page show updated assessment year
        $kwarranDeskRes3 = $this->withSession($kwarran)->get('/desk');
        $this->assertSame(2028, $kwarranDeskRes3->viewData('assessmentYear'));

        $homeRes2 = $this->get('/');
        $this->assertSame(2028, $homeRes2->viewData('assessmentYear'));
    }

    public function test_admin_verifikasi_and_dashboard_data_isolate_scores_by_selected_periode(): void
    {
        $admin = $this->adminSession();
        $kwarranId = $this->kwarranId('kwarran_babakanmadang');

        DB::table('app_md_periode')->insert([
            'name_periode' => 'Evaluasi Kwartir Ranting Tergiat 2027',
            'th_periode' => 2027,
            'id_user' => 1,
            'tgl_data' => now(),
            'flag_del' => 0,
        ]);

        // Save volume 200 (200 * 50% = 100) to active 2026 period and volume 300 (300 * 50% = 150) to 2027 period
        $this->withSession($admin)->postJson(route('desk.eviden'), [
            'tab' => 'ORGANISASI',
            'indicator_id' => 1,
            'mode' => 'asesor',
            'kwarran_id' => $kwarranId,
            'periode' => 2026,
            'val_jum1' => 100,
            'val_note1' => 'Nilai tahun 2026',
        ])->assertOk();

        $this->withSession($admin)->postJson(route('desk.eviden'), [
            'tab' => 'ORGANISASI',
            'indicator_id' => 1,
            'mode' => 'asesor',
            'kwarran_id' => $kwarranId,
            'periode' => 2027,
            'val_jum1' => 80,
            'val_note1' => 'Nilai tahun 2027',
        ])->assertOk();

        $verif2027 = $this->withSession($admin)
            ->get('/admin/verifikasi?kwarran=Kwarran%20Babakan%20Madang&periode=2027');
        $verif2027->assertOk();
        $ind2027 = $verif2027->viewData('indicators')[0] ?? [];
        $this->assertEqualsWithDelta(40.0, (float) ($ind2027['nilai_akhir'] ?? 0), 0.01);
        $this->assertSame('Nilai tahun 2027', $ind2027['evaluator']['review'] ?? '');

        $ajax2026 = $this->withSession($admin)
            ->getJson('/admin/dashboard/data?periode=2026&kwartir=kwarcab&verifikasi_kwarran='.$kwarranId);
        $ajax2026->assertOk()
            ->assertJsonPath('data.selectedYear', 2026)
            ->assertJsonPath('data.indicatorsByCategory.organisasi.0.nilai_akhir', 50);
    }

    public function test_switching_th_periode_creates_isolated_period_without_overwriting_prior_year_scores(): void
    {
        $admin = $this->adminSession();
        $kwarran = $this->kwarranSession();
        $asesor = $this->asesorSession();
        $kwarranId = $this->kwarranId('kwarran_babakanmadang');

        $this->withSession($kwarran)->postJson(route('desk.eviden'), [
            'tab' => 'ORGANISASI',
            'indicator_id' => 1,
            'mode' => 'mandiri',
            'val_jum' => 80,
            'val_url' => 'https://drive.google.com/eviden-2026',
            'val_note' => 'Eviden tahun 2026',
        ])->assertOk();

        $this->withSession($admin)->postJson(route('desk.eviden'), [
            'tab' => 'ORGANISASI',
            'indicator_id' => 1,
            'mode' => 'asesor',
            'kwarran_id' => $kwarranId,
            'val_jum1' => 70,
            'val_note1' => 'Verifikasi 2026',
        ])->assertOk();

        $switchRes = $this->withSession($admin)->putJson('/admin/master-data/config/3', [
            'name_config' => 'TH_PERIODE',
            'comt_config' => 'Tahun Periode Evaluasi',
            'value_config' => '2027',
        ]);

        $switchRes->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('active_year', 2027);

        $periods = $switchRes->json('periods');
        $this->assertIsArray($periods);
        $p2027 = collect($periods)->firstWhere('th_periode', 2027);
        $p2026 = collect($periods)->firstWhere('th_periode', 2026);
        $this->assertNotNull($p2027);
        $this->assertNotNull($p2026);
        $this->assertTrue((bool) $p2027['is_active']);
        $this->assertFalse((bool) $p2026['is_active']);

        $this->assertDatabaseHas('app_md_periode', [
            'id_periode' => 1,
            'th_periode' => 2026,
            'flag_del' => 0,
        ]);
        $row2027 = DB::table('app_md_periode')->where('th_periode', 2027)->where('flag_del', 0)->first();
        $this->assertNotNull($row2027);
        $this->assertGreaterThan(1, (int) $row2027->id_periode);

        $this->assertSame(2027, session('admin_dashboard_periode'));

        $adminDash2027 = $this->getJson('/admin/dashboard/data');
        $adminDash2027->assertOk()->assertJsonPath('data.selectedYear', 2027);

        $adminDash2026 = $this->getJson('/admin/dashboard/data?periode=2026&kwartir=kwarcab&verifikasi_kwarran='.$kwarranId);
        $adminDash2026->assertOk()
            ->assertJsonPath('data.selectedYear', 2026)
            ->assertJsonPath('data.indicatorsByCategory.organisasi.0.nilai_akhir', 35);

        $kwarranDesk2027 = $this->withSession($kwarran)->get('/desk');
        $kwarranDesk2027->assertOk();
        $this->assertSame(2027, $kwarranDesk2027->viewData('assessmentYear'));
        $this->assertEqualsWithDelta(0.0, (float) ($kwarranDesk2027->viewData('initialCategoryPoints')['organisasi'] ?? -1), 0.01);

        $kwarranDesk2026 = $this->withSession($kwarran)->get('/desk?periode=2026');
        $kwarranDesk2026->assertOk();
        $this->assertSame(2026, $kwarranDesk2026->viewData('assessmentYear'));
        $this->assertEqualsWithDelta(40.0, (float) ($kwarranDesk2026->viewData('initialCategoryPoints')['organisasi'] ?? 0), 0.01);

        $asesorDesk2027 = $this->withSession($asesor)->get('/desk');
        $asesorDesk2027->assertOk();
        $this->assertSame(2027, $asesorDesk2027->viewData('assessmentYear'));
        $this->assertEqualsWithDelta(0.0, (float) ($asesorDesk2027->viewData('initialCategoryPoints')['organisasi'] ?? -1), 0.01);

        $save2027 = $this->withSession($asesor)->postJson(route('desk.eviden'), [
            'tab' => 'ORGANISASI',
            'indicator_id' => 1,
            'mode' => 'asesor',
            'kwarran_id' => $kwarranId,
            'val_jum1' => 90,
            'val_note1' => 'Verifikasi 2027',
        ]);
        $save2027->assertOk()->assertJsonPath('data.id_periode', (int) $row2027->id_periode);

        $this->assertDatabaseHas('app_md_penilaian', [
            'id_instansi' => $kwarranId,
            'id_indikator' => 1,
            'id_periode' => 1,
            'jum_nilai1' => 70.00,
        ]);
        $this->assertDatabaseHas('app_md_penilaian', [
            'id_instansi' => $kwarranId,
            'id_indikator' => 1,
            'id_periode' => (int) $row2027->id_periode,
            'jum_nilai1' => 90.00,
        ]);

        $switchBack = $this->withSession($admin)->putJson('/admin/master-data/config/3', [
            'name_config' => 'TH_PERIODE',
            'comt_config' => 'Tahun Periode Evaluasi',
            'value_config' => '2026',
        ]);
        $switchBack->assertOk()->assertJsonPath('active_year', 2026);
        $this->assertSame(1, DB::table('app_md_periode')->where('th_periode', 2026)->count());
    }

    public function test_updating_th_periode_rejects_invalid_year_values(): void
    {
        $admin = $this->adminSession();

        $this->withSession($admin)->putJson('/admin/master-data/config/3', [
            'name_config' => 'TH_PERIODE',
            'comt_config' => 'Tahun Periode Evaluasi',
            'value_config' => 'abcd',
        ])->assertStatus(422)->assertJsonPath('success', false);

        $this->withSession($admin)->putJson('/admin/master-data/config/3', [
            'name_config' => 'TH_PERIODE',
            'comt_config' => 'Tahun Periode Evaluasi',
            'value_config' => '1999',
        ])->assertStatus(422)->assertJsonPath('success', false);

        $this->withSession($admin)->putJson('/admin/master-data/config/3', [
            'name_config' => 'TH_PERIODE',
            'comt_config' => 'Tahun Periode Evaluasi',
            'value_config' => '20265',
        ])->assertStatus(422)->assertJsonPath('success', false);

        $this->assertDatabaseHas('app_sys_config', [
            'id_config' => 3,
            'value_config' => '2026',
        ]);
        $this->assertSame(1, DB::table('app_md_periode')->count());

        $this->withSession($admin)->putJson('/admin/master-data/config/3', [
            'name_config' => 'TH_PERIODE',
            'comt_config' => 'Tahun Periode Evaluasi',
            'value_config' => '2105',
        ])->assertOk()->assertJsonPath('active_year', 2105);
    }
}

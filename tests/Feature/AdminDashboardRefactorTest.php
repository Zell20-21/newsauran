<?php

namespace Tests\Feature;

use App\Actions\Admin\BuildAdminDashboardData;
use Database\Seeders\AssessmentEvaluationSeeder;
use Database\Seeders\SauranDatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardRefactorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SauranDatabaseSeeder::class);
        $this->seed(AssessmentEvaluationSeeder::class);
    }

    public function test_build_admin_dashboard_data_returns_kwarcab_average_by_default(): void
    {
        $action = app(BuildAdminDashboardData::class);
        $data = $action->handle();

        $this->assertTrue($data['isKwarcab']);
        $this->assertSame('Kwarcab Kabupaten Bogor', $data['activeProfile']['name']);
        $this->assertSame(40, $data['totalKwarrans']);
        $this->assertCount(40, $data['leaderboard']);
        $this->assertGreaterThan(0, $data['kwarcabProfile']['skor_total']);
        $this->assertLessThanOrEqual(100, $data['kwarcabProfile']['skor_total']);
        $this->assertArrayHasKey('organisasi', $data['kwarcabProfile']['scores']);
    }

    public function test_build_admin_dashboard_data_resolves_specific_kwarran_with_indicators(): void
    {
        $action = app(BuildAdminDashboardData::class);
        $data = $action->handle(null, 'Kwarran Babakan Madang', 'verifikasi');

        $this->assertFalse($data['isKwarcab']);
        $this->assertStringContainsString('Babakan Madang', $data['activeProfile']['name']);
        $this->assertNotEmpty($data['kwarranIndicatorDetails']);
        $this->assertArrayHasKey(1, $data['kwarranIndicatorDetails']); // Bidang 1 indicators exist
    }

    public function test_build_admin_dashboard_data_toggles_between_verifikasi_and_mandiri(): void
    {
        $action = app(BuildAdminDashboardData::class);
        $dataVerif = $action->handle(null, 'kwarcab', 'verifikasi');
        $dataMandiri = $action->handle(null, 'kwarcab', 'mandiri');

        $this->assertSame('verifikasi', $dataVerif['scoreType']);
        $this->assertSame('mandiri', $dataMandiri['scoreType']);
        $this->assertIsFloat($dataVerif['kwarcabProfile']['skor_total']);
        $this->assertIsFloat($dataMandiri['kwarcabProfile']['skor_total']);
    }

    public function test_admin_dashboard_data_json_endpoint_requires_admin_session(): void
    {
        $response = $this->getJson(route('admin.dashboard.data'));
        $response->assertStatus(401);
    }

    public function test_admin_dashboard_data_endpoint_rejects_non_admin_roles_bfla(): void
    {
        // 1. Asesor role must be rejected with 401
        $asesorResponse = $this->withSession([
            'user_role' => 'asesor',
            'asesor' => ['id' => 1, 'name' => 'Asesor Test'],
        ])->getJson(route('admin.dashboard.data'));
        $asesorResponse->assertStatus(401);

        // 2. Kwarran role must be rejected with 401
        $kwarranResponse = $this->withSession([
            'user_role' => 'kwarran',
            'kwarran' => ['id_instansi' => 1, 'name' => 'Kwarran Test'],
        ])->getJson(route('admin.dashboard.data'));
        $kwarranResponse->assertStatus(401);
    }

    public function test_admin_dashboard_data_handles_malformed_and_injected_parameters_safely(): void
    {
        $response = $this->withSession([
            'user_role' => 'admin',
            'admin' => [
                'id_user' => 1,
                'name' => 'Admin Super Test',
                'role' => 'admin',
            ],
        ])->getJson(route('admin.dashboard.data', [
            'periode' => -9999,
            'kwartir' => "' OR '1'='1' --",
            'score_type' => '<script>alert(1)</script>',
        ]));

        $response->assertOk();
        $response->assertJson([
            'success' => true,
        ]);
        $data = $response->json('data');
        $this->assertTrue($data['isKwarcab']);
        $this->assertSame('verifikasi', $data['scoreType']);
    }

    public function test_admin_dashboard_data_json_endpoint_works_for_authenticated_admin(): void
    {
        $response = $this->withSession([
            'user_role' => 'admin',
            'admin' => [
                'id_user' => 1,
                'name' => 'Admin Super Test',
                'role' => 'admin',
            ],
        ])->getJson(route('admin.dashboard.data', [
            'periode' => 2026,
            'kwartir' => 'kwarcab',
            'score_type' => 'verifikasi',
        ]));

        $response->assertOk();
        $response->assertJsonStructure([
            'success',
            'data' => [
                'periods',
                'selectedPeriod',
                'selectedYear',
                'scoreType',
                'categories',
                'leaderboard',
                'kwarcabProfile',
                'activeProfile',
                'isKwarcab',
                'kwarranIndicatorDetails',
                'top3',
                'totalKwarrans',
            ],
        ]);
    }

    public function test_admin_page_loads_successfully_with_refactored_dashboard(): void
    {
        $response = $this->withSession([
            'user_role' => 'admin',
            'admin' => [
                'id_user' => 1,
                'name' => 'Admin Super Test',
                'role' => 'admin',
            ],
        ])->get(route('admin', ['tab' => 'dashboard']));

        $response->assertOk();
        $response->assertSee('EVALUASI KWARCAB');
        $response->assertSee('NILAI KWARTIR RANTING');
    }

    public function test_dashboard_defaults_to_kwarcab_on_fresh_login_without_session(): void
    {
        $response = $this->withSession([
            'user_role' => 'admin',
            'admin' => [
                'id_user' => 1,
                'name' => 'Admin Super Test',
                'role' => 'admin',
            ],
        ])->get(route('admin', ['tab' => 'dashboard']));

        $response->assertOk();
        $dashboardData = $response->viewData('dashboardData');
        $this->assertNotNull($dashboardData);
        $this->assertTrue($dashboardData['isKwarcab']);
        $this->assertSame('Kwarcab Kabupaten Bogor', $dashboardData['activeProfile']['name']);
    }

    public function test_dashboard_kwartir_selection_persists_in_session_across_refreshes(): void
    {
        // 1. User selects Kwarcab via endpoint
        $response = $this->withSession([
            'user_role' => 'admin',
            'admin' => [
                'id_user' => 1,
                'name' => 'Admin Super Test',
                'role' => 'admin',
            ],
        ])->getJson(route('admin.dashboard.data', [
            'kwartir' => 'kwarcab',
        ]));

        $response->assertOk();
        $response->assertSessionHas('admin_dashboard_kwartir', 'kwarcab');

        // 2. User refreshes the dashboard page without any query parameter
        $refreshResponse = $this->withSession([
            'user_role' => 'admin',
            'admin' => [
                'id_user' => 1,
                'name' => 'Admin Super Test',
                'role' => 'admin',
            ],
            'admin_dashboard_kwartir' => 'kwarcab',
        ])->get(route('admin', ['tab' => 'dashboard']));

        $refreshResponse->assertOk();
        $dashboardData = $refreshResponse->viewData('dashboardData');
        $this->assertNotNull($dashboardData);
        $this->assertTrue($dashboardData['isKwarcab']);
        $this->assertSame('Kwarcab Kabupaten Bogor', $dashboardData['activeProfile']['name']);
    }

    public function test_dashboard_ignores_tab2_kwarran_query_parameter(): void
    {
        // When tab 2 verifikasi leaves a 'kwarran' param, tab 1 dashboard must NOT be hijacked
        $response = $this->withSession([
            'user_role' => 'admin',
            'admin' => [
                'id_user' => 1,
                'name' => 'Admin Super Test',
                'role' => 'admin',
            ],
        ])->get(route('admin', ['tab' => 'dashboard', 'kwarran' => 'Kwarran Babakan Madang']));

        $response->assertOk();
        $dashboardData = $response->viewData('dashboardData');
        $this->assertNotNull($dashboardData);
        // Should remain Kwarcab default because kwartir param was not specified
        $this->assertTrue($dashboardData['isKwarcab']);
        $this->assertSame('Kwarcab Kabupaten Bogor', $dashboardData['activeProfile']['name']);
    }

    public function test_verifikasi_nav_button_has_smooth_hide_directive_bound_to_kwarcab_state(): void
    {
        $response = $this->withSession([
            'user_role' => 'admin',
            'admin' => [
                'id_user' => 1,
                'name' => 'Admin Super Test',
                'role' => 'admin',
            ],
        ])->get(route('admin', ['tab' => 'dashboard']));

        $response->assertOk();
        $response->assertSee('x-show="!dashboardIsKwarcab"', false);
        $response->assertSee('x-transition:enter-start="opacity-0 scale-95"', false);
    }

    public function test_admin_verifikasi_tab_sets_is_kwarcab_false_and_syncs_active_profile(): void
    {
        $response = $this->withSession([
            'user_role' => 'admin',
            'admin' => [
                'id_user' => 1,
                'name' => 'Admin Super Test',
                'role' => 'admin',
            ],
        ])->get(route('admin', ['tab' => 'verifikasi']));

        $response->assertOk();
        $dashboardData = $response->viewData('dashboardData');
        $this->assertNotNull($dashboardData);
        $this->assertFalse($dashboardData['isKwarcab']);
        $this->assertNotEmpty($dashboardData['activeProfile']['name']);
    }
}

<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AssessmentIntegrityTest extends TestCase
{
    public function test_kwarran_cannot_submit_negative_evidence_volume_through_legacy_field(): void
    {
        $response = $this->withSession($this->kwarranSession())->postJson(route('desk.eviden'), [
            'indicator_id' => $this->indicatorId('ORGANISASI'),
            'tab' => 'organisasi',
            'mode' => 'mandiri',
            'val_jum' => -1,
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['val_jum']);
    }

    public function test_store_eviden_rejects_negative_volume_and_allows_unbounded_positive_volume(): void
    {
        $negativeAsesor = $this->withSession($this->asesorSession())->postJson(route('desk.eviden'), [
            'indicator_id' => $this->indicatorId('ORGANISASI'),
            'kwarran_id' => $this->kwarranId(),
            'tab' => 'organisasi',
            'mode' => 'akhir',
            'val_jum1' => -5,
        ]);

        $negativeAsesor->assertUnprocessable();
        $negativeAsesor->assertJsonValidationErrors(['val_jum1']);

        $overMandiri = $this->withSession($this->kwarranSession())->postJson(route('desk.eviden'), [
            'indicator_id' => $this->indicatorId('ORGANISASI'),
            'tab' => 'organisasi',
            'mode' => 'mandiri',
            'val_jum' => 150,
            'val_url' => 'https://drive.google.com/over-mandiri',
        ]);

        $overMandiri->assertOk()
            ->assertJsonPath('data.volume', 150)
            ->assertJsonPath('data.nilai', 75);

        $overAsesor = $this->withSession($this->asesorSession())->postJson(route('desk.eviden'), [
            'indicator_id' => $this->indicatorId('ORGANISASI'),
            'kwarran_id' => $this->kwarranId(),
            'tab' => 'organisasi',
            'mode' => 'akhir',
            'val_jum1' => 200,
            'val_note1' => 'Volume melebihi 100',
        ]);

        $overAsesor->assertOk()
            ->assertJsonPath('data.volume', 200)
            ->assertJsonPath('data.nilai', 100);
    }

    public function test_asesor_evidence_is_saved_for_the_selected_kwarran(): void
    {
        $targetId = $this->kwarranId('kwarran_bojonggede');
        $otherId = $this->kwarranId();
        $indicatorId = $this->indicatorId('KEU-ADM-SAR');

        $response = $this->withSession($this->asesorSession())->postJson(route('desk.eviden'), [
            'indicator_id' => $indicatorId,
            'kwarran_id' => $targetId,
            'tab' => 'keuangan',
            'mode' => 'akhir',
            'val_jum1' => 80,
            'val_note1' => 'Berkas sesuai.',
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('app_md_penilaian', [
            'id_instansi' => $targetId,
            'id_indikator' => $indicatorId,
            'jum_nilai1' => 80,
            'val_nilai1' => 40.0,
        ]);
        $this->assertDatabaseMissing('app_md_penilaian', [
            'id_instansi' => $otherId,
            'id_indikator' => $indicatorId,
            'jum_nilai1' => 80,
        ]);
    }

    public function test_asesor_evidence_without_a_target_is_rejected(): void
    {
        $response = $this->withSession($this->asesorSession())->postJson(route('desk.eviden'), [
            'indicator_id' => $this->indicatorId('ORGANISASI'),
            'tab' => 'organisasi',
            'mode' => 'akhir',
            'val_jum1' => 80,
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['kwarran_id']);
    }

    public function test_evidence_rejects_an_invalid_mode_and_url(): void
    {
        $response = $this->withSession($this->kwarranSession())->postJson(route('desk.eviden'), [
            'indicator_id' => $this->indicatorId('ORGANISASI'),
            'tab' => 'organisasi',
            'mode' => 'administrator',
            'val_jum' => 10,
            'val_url' => 'javascript:alert(1)',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['mode', 'val_url']);
    }

    public function test_internal_database_errors_return_problem_details_without_driver_messages(): void
    {
        $indicatorId = $this->indicatorId('ORGANISASI');
        Schema::drop('app_md_penilaian');

        $response = $this->withSession($this->kwarranSession())->postJson(route('desk.eviden'), [
            'indicator_id' => $indicatorId,
            'tab' => 'organisasi',
            'mode' => 'mandiri',
            'val_jum' => 10,
        ]);

        $response->assertStatus(500);
        $response->assertHeader('Content-Type', 'application/problem+json');
        $response->assertJson([
            'title' => 'Penyimpanan gagal',
            'status' => 500,
        ]);
        $response->assertDontSee('SQLSTATE');
    }

    public function test_dashboard_database_failure_does_not_render_sample_assessment_data(): void
    {
        Schema::drop('app_md_penilaian');

        $response = $this->withSession($this->kwarranSession())->get(route('desk'));

        $response->assertStatus(503);
        $response->assertSee('Data penilaian tidak dapat dimuat');
        $response->assertDontSee('link google drive');
    }

    public function test_successful_legacy_md5_login_rehashes_the_password(): void
    {
        DB::table('app_md_user')
            ->where('login_user', 'asesor_tergiat')
            ->update(['pswd' => md5('legacy-secret')]);

        $response = $this->post(route('login'), [
            'role' => 'asesor',
            'username' => 'asesor_tergiat',
            'password' => 'legacy-secret',
        ]);

        $response->assertRedirect(route('desk'));
        $storedHash = DB::table('app_md_user')
            ->where('login_user', 'asesor_tergiat')
            ->value('pswd');
        $this->assertTrue(Hash::check('legacy-secret', $storedHash));
        $this->assertNotSame(md5('legacy-secret'), $storedHash);
    }

    public function test_plaintext_passwords_are_not_accepted(): void
    {
        DB::table('app_md_user')
            ->where('login_user', 'asesor_tergiat')
            ->update(['pswd' => 'plaintext-secret']);

        $response = $this->post(route('login'), [
            'role' => 'asesor',
            'username' => 'asesor_tergiat',
            'password' => 'plaintext-secret',
        ]);

        $response->assertRedirect(route('home'));
        $response->assertSessionMissing('asesor');
    }

    public function test_logout_requires_a_csrf_protected_post_request(): void
    {
        $this->withSession($this->kwarranSession())
            ->get('/logout')
            ->assertMethodNotAllowed();

        $this->withSession($this->kwarranSession())
            ->post(route('logout'))
            ->assertRedirect(route('home'));
    }

    public function test_repeated_evidence_submission_updates_one_assessment_row(): void
    {
        $indicatorId = $this->indicatorId('ORGANISASI');
        $payload = [
            'indicator_id' => $indicatorId,
            'tab' => 'organisasi',
            'mode' => 'mandiri',
            'val_jum' => 100,
        ];

        $this->withSession($this->kwarranSession())->postJson(route('desk.eviden'), $payload)->assertOk();
        $this->withSession($this->kwarranSession())->postJson(route('desk.eviden'), [
            ...$payload,
            'val_jum' => 80,
        ])->assertOk();

        $this->assertSame(1, DB::table('app_md_penilaian')
            ->where('id_instansi', $this->kwarranId())
            ->where('id_indikator', $indicatorId)
            ->count());
        $this->assertDatabaseHas('app_md_penilaian', [
            'id_instansi' => $this->kwarranId(),
            'id_indikator' => $indicatorId,
            'jum_nilai0' => 80,
            'val_nilai0' => 40.0,
        ]);
    }

    private function indicatorId(string $code): int
    {
        $id = DB::table('app_md_indikator as indikator')
            ->join('app_md_bidang as bidang', 'bidang.id_bidang', '=', 'indikator.id_bidang')
            ->where('bidang.code_bidang', $code)
            ->where('indikator.order_indikator', 1)
            ->value('indikator.id_indikator');

        if ($id === null) {
            throw new \RuntimeException("Indikator {$code} tidak tersedia.");
        }

        return (int) $id;
    }
}

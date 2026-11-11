<?php

namespace Tests\Feature;

use App\Models\Asesor;
use App\Models\Bidang;
use App\Models\Indikator;
use App\Models\Instansi;
use App\Models\Periode;
use Tests\TestCase;

class EloquentModelsAndRequestsTest extends TestCase
{
    public function test_instansi_model_queries_active_kwarrans_with_global_scope(): void
    {
        $kwarrans = Instansi::where('cat_instansi', 'KWARRAN')->get();

        $this->assertGreaterThanOrEqual(40, $kwarrans->count());
        foreach ($kwarrans as $k) {
            $this->assertEquals(0, $k->flag_del);
            $this->assertNotEmpty($k->name_instansi);
        }
    }

    public function test_bidang_model_has_relation_to_indikators(): void
    {
        $bidangs = Bidang::with('indikators')->orderBy('order_bidang')->get();

        $this->assertCount(16, $bidangs);
        foreach ($bidangs as $b) {
            $this->assertEquals(0, $b->flag_del);
            $this->assertGreaterThan(0, $b->indikators->count());
        }
    }

    public function test_indikator_model_belongs_to_bidang(): void
    {
        $indikator = Indikator::with('bidang')->first();

        $this->assertNotNull($indikator);
        $this->assertEquals(0, $indikator->flag_del);
        $this->assertNotNull($indikator->bidang);
        $this->assertEquals($indikator->id_bidang, $indikator->bidang->id_bidang);
    }

    public function test_periode_model_retrieves_active_period(): void
    {
        $periode = Periode::orderBy('th_periode', 'desc')->first();

        $this->assertNotNull($periode);
        $this->assertEquals(0, $periode->flag_del);
        $this->assertNotEmpty($periode->name_periode);
    }

    public function test_asesor_model_retrieves_active_asesors(): void
    {
        $asesors = Asesor::all();

        $this->assertGreaterThanOrEqual(1, $asesors->count());
        foreach ($asesors as $a) {
            $this->assertEquals(0, $a->flag_del);
            $this->assertNotEmpty($a->name_asesor);
        }
    }

    public function test_sauran_dev_account_command_sets_expected_credentials(): void
    {
        $this->artisan('sauran:dev-account')
            ->assertSuccessful()
            ->expectsOutputToContain('Akun pengujian lokal berhasil disiapkan');
    }
}

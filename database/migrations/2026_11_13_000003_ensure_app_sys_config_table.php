<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('app_sys_config')) {
            Schema::create('app_sys_config', function (Blueprint $table): void {
                $table->increments('id_config');
                $table->string('name_config', 50);
                $table->string('value_config', 255);
                $table->string('comt_config', 255);
                $table->unsignedBigInteger('id_user')->default(1);
                $table->dateTime('tgl_data')->nullable();
                $table->unsignedTinyInteger('flag_del')->default(0);

                $table->index(['flag_del', 'name_config']);
            });
        }

        // Ensure default configs exist
        $defaultConfigs = [
            [
                'id_config' => 1,
                'name_config' => 'ENTRY_MODE',
                'value_config' => '1',
                'comt_config' => 'Mode Entry Eviden',
                'id_user' => 1,
                'tgl_data' => now(),
                'flag_del' => 0,
            ],
            [
                'id_config' => 2,
                'name_config' => 'VERIFIKASI_MODE',
                'value_config' => '1',
                'comt_config' => 'Mode Verifikasi Asesor',
                'id_user' => 1,
                'tgl_data' => now(),
                'flag_del' => 0,
            ],
            [
                'id_config' => 3,
                'name_config' => 'TH_PERIODE',
                'value_config' => '2026',
                'comt_config' => 'Tahun Periode Evaluasi',
                'id_user' => 1,
                'tgl_data' => now(),
                'flag_del' => 0,
            ],
        ];

        foreach ($defaultConfigs as $cfg) {
            $exists = DB::table('app_sys_config')
                ->where('name_config', $cfg['name_config'])
                ->exists();

            if (! $exists) {
                DB::table('app_sys_config')->insert($cfg);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Keep table intact to prevent accidental loss in production
    }
};

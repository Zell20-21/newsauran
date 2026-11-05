<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('app_md_penilaian')) {
            Schema::create('app_md_penilaian', function (Blueprint $table) {
                $table->increments('id_penilaian');
                $table->integer('id_periode');
                $table->integer('id_instansi');
                $table->integer('id_bidang');
                $table->integer('id_indikator');
                $table->string('url_eviden', 300)->default('');
                $table->string('note_eviden', 300)->default('');
                $table->integer('jum_nilai0')->default(0);
                $table->decimal('val_nilai0', 12, 2)->default(0);
                $table->integer('jum_nilai1')->default(0);
                $table->decimal('val_nilai1', 12, 2)->default(0);
                $table->string('note_asesor', 300)->default('');
                $table->tinyInteger('id_user')->default(1);
                $table->dateTime('tgl_data')->nullable();
                $table->tinyInteger('flag_del')->default(0);

                $table->index(['id_instansi', 'id_periode'], 'idx_instansi_periode');
                $table->index(['id_indikator', 'id_instansi', 'id_periode'], 'idx_ind_inst_per');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('app_md_penilaian');
    }
};

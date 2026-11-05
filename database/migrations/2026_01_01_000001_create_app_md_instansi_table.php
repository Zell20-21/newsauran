<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('app_md_instansi')) {
            Schema::create('app_md_instansi', function (Blueprint $table) {
                $table->integer('id_instansi')->primary();
                $table->string('name_instansi');
                $table->string('comt_instansi')->default('');
                $table->string('cat_instansi', 20)->default('-');
                $table->integer('id_panduwil')->default(1);
                $table->string('addr_instansi')->default('');
                $table->integer('id_kec')->default(0);
                $table->string('telp_instansi')->default('');
                $table->string('mail_instansi')->default('');
                $table->integer('masabakti_start')->default(0);
                $table->integer('masabakti_end')->default(0);
                $table->string('no_sk')->default('');
                $table->dateTime('tgl_sk')->nullable();
                $table->string('status_aktif', 50)->default('AKTIF');
                $table->string('media_fb')->default('');
                $table->string('media_ig')->default('');
                $table->string('media_yt')->default('');
                $table->string('media_x')->default('');
                $table->string('media_tiktok')->default('');
                $table->string('gps_lat')->default('');
                $table->string('gps_long')->default('');
                $table->string('nama_oprdata')->default('');
                $table->string('telp_oprdata')->default('');
                $table->string('nama_oprsosmed')->default('');
                $table->string('telp_oprsosmed')->default('');
                $table->string('code_instansi')->nullable();
                $table->string('st_pswd')->default('');
                $table->tinyInteger('id_user')->default(1);
                $table->dateTime('tgl_data')->nullable();
                $table->tinyInteger('flag_del')->default(0);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('app_md_instansi');
    }
};

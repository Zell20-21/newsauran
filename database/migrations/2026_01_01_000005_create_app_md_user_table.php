<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('app_md_user')) {
            Schema::create('app_md_user', function (Blueprint $table) {
                $table->integer('id_user')->primary();
                $table->string('name_user');
                $table->string('gelar_dpn', 50)->default('');
                $table->string('gelar_blk', 50)->default('');
                $table->string('login_user');
                $table->string('pswd');
                $table->integer('level_user')->default(1);
                $table->integer('id_company')->default(0);
                $table->integer('id_branch')->default(0);
                $table->string('nip_user', 50)->default('');
                $table->integer('id_golongan')->default(0);
                $table->string('telp_user')->default('');
                $table->string('email_user')->default('');
                $table->integer('id_jabatan')->default(0);
                $table->integer('id_instansi')->default(0);
                $table->integer('id_bidang')->default(0);
                $table->integer('id_bidangsub')->default(0);
                $table->string('comt_user')->default('');
                $table->tinyInteger('flag_del')->default(0);
                $table->tinyInteger('islogin')->default(0);
                $table->tinyInteger('dispmode')->nullable();
                $table->string('filter1')->nullable();
                $table->string('filter2')->nullable();
                $table->string('filter3')->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('app_md_user');
    }
};

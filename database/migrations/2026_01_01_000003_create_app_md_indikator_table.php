<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('app_md_indikator')) {
            Schema::create('app_md_indikator', function (Blueprint $table) {
                $table->integer('id_indikator')->primary();
                $table->integer('id_bidang');
                $table->string('name_indikator', 255);
                $table->string('note_indikator', 255)->default('');
                $table->decimal('bobot_indikator', 12, 2)->default(0);
                $table->tinyInteger('order_indikator')->default(0);
                $table->tinyInteger('id_user')->default(1);
                $table->dateTime('tgl_data')->nullable();
                $table->tinyInteger('flag_del')->default(0);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('app_md_indikator');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('app_md_asesor')) {
            Schema::create('app_md_asesor', function (Blueprint $table) {
                $table->integer('id_asesor')->primary();
                $table->string('name_asesor', 200);
                $table->string('jab_asesor', 150);
                $table->string('note_asesor')->default('');
                $table->tinyInteger('id_user')->default(1);
                $table->dateTime('tgl_data')->nullable();
                $table->tinyInteger('flag_del')->default(0);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('app_md_asesor');
    }
};

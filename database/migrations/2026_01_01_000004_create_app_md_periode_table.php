<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('app_md_periode')) {
            Schema::create('app_md_periode', function (Blueprint $table) {
                $table->integer('id_periode')->primary();
                $table->string('name_periode', 100);
                $table->integer('th_periode');
                $table->tinyInteger('id_user')->default(1);
                $table->dateTime('tgl_data')->nullable();
                $table->tinyInteger('flag_del')->default(0);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('app_md_periode');
    }
};

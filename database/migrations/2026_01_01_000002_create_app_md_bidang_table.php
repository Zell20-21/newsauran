<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('app_md_bidang')) {
            Schema::create('app_md_bidang', function (Blueprint $table) {
                $table->integer('id_bidang')->primary();
                $table->string('name_bidang', 100);
                $table->string('code_bidang', 50);
                $table->decimal('bobot_bidang', 12, 2)->default(0);
                $table->tinyInteger('order_bidang')->default(0);
                $table->tinyInteger('id_user')->default(1);
                $table->dateTime('tgl_data')->nullable();
                $table->tinyInteger('flag_del')->default(0);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('app_md_bidang');
    }
};

<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('app_md_predikat')) {
            Schema::create('app_md_predikat', function (Blueprint $table): void {
                $table->increments('id_predikat');
                $table->string('name_predikat', 100);
                $table->decimal('min_nilai', 12, 2);
                $table->decimal('max_nilai', 12, 2)->nullable();
                $table->string('ket_predikat', 255)->nullable();
                $table->integer('id_user')->default(1);
                $table->dateTime('tgl_data')->nullable();
                $table->unsignedTinyInteger('flag_del')->default(0);

                $table->index(['flag_del', 'min_nilai', 'max_nilai']);
            });
        }

        if (DB::table('app_md_predikat')->count() === 0) {
            $now = now()->format('Y-m-d H:i:s');
            DB::table('app_md_predikat')->insert([
                [
                    'name_predikat' => 'Tergiat Utama',
                    'min_nilai' => 85.00,
                    'max_nilai' => 100.00,
                    'ket_predikat' => 'Kualifikasi Sangat Baik',
                    'id_user' => 1,
                    'tgl_data' => $now,
                    'flag_del' => 0,
                ],
                [
                    'name_predikat' => 'Tergiat Madya',
                    'min_nilai' => 70.00,
                    'max_nilai' => 84.99,
                    'ket_predikat' => 'Kualifikasi Baik',
                    'id_user' => 1,
                    'tgl_data' => $now,
                    'flag_del' => 0,
                ],
                [
                    'name_predikat' => 'Tergiat Pratama',
                    'min_nilai' => 55.00,
                    'max_nilai' => 69.99,
                    'ket_predikat' => 'Kualifikasi Cukup',
                    'id_user' => 1,
                    'tgl_data' => $now,
                    'flag_del' => 0,
                ],
                [
                    'name_predikat' => 'Kurang',
                    'min_nilai' => 0.01,
                    'max_nilai' => 54.99,
                    'ket_predikat' => 'Perlu Pembinaan',
                    'id_user' => 1,
                    'tgl_data' => $now,
                    'flag_del' => 0,
                ],
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('app_md_predikat');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('app_md_penugasan_asesor')) {
            Schema::create('app_md_penugasan_asesor', function (Blueprint $table) {
                $table->integer('id_penugasan')->primary();
                $table->string('name_tim', 100);
                $table->string('wilayah_tugas', 150);
                $table->text('kwarrans');
                $table->integer('order_penugasan')->default(1);
                $table->tinyInteger('id_user')->default(1);
                $table->dateTime('tgl_data')->nullable();
                $table->tinyInteger('flag_del')->default(0);
            });

            $initial = [
                ['id_penugasan' => 1, 'name_tim' => 'Asesor #1', 'wilayah_tugas' => 'Wilayah Penugasan I', 'kwarrans' => 'KWARRAN BABAKAN MADANG, BOJONG GEDE, CARINGIN, CARIU', 'order_penugasan' => 1, 'id_user' => 1, 'tgl_data' => now(), 'flag_del' => 0],
                ['id_penugasan' => 2, 'name_tim' => 'Asesor #2', 'wilayah_tugas' => 'Wilayah Penugasan II', 'kwarrans' => 'KWARRAN CIAMPEA, CIAWI, CIBINONG, CIBUNGBULANG', 'order_penugasan' => 2, 'id_user' => 1, 'tgl_data' => now(), 'flag_del' => 0],
                ['id_penugasan' => 3, 'name_tim' => 'Asesor #3', 'wilayah_tugas' => 'Wilayah Penugasan III', 'kwarrans' => 'KWARRAN CIGOMBONG, CIGUDEG, CIJERUK, CILEUNGSI', 'order_penugasan' => 3, 'id_user' => 1, 'tgl_data' => now(), 'flag_del' => 0],
                ['id_penugasan' => 4, 'name_tim' => 'Asesor #4', 'wilayah_tugas' => 'Wilayah Penugasan IV', 'kwarrans' => 'KWARRAN CIOMAS, CISARUA, CISEENG, CITEUREUP', 'order_penugasan' => 4, 'id_user' => 1, 'tgl_data' => now(), 'flag_del' => 0],
                ['id_penugasan' => 5, 'name_tim' => 'Asesor #5', 'wilayah_tugas' => 'Wilayah Penugasan V', 'kwarrans' => 'KWARRAN DRAMAGA, GUNUNG PUTRI, GUNUNG SINDUR, JASINGA', 'order_penugasan' => 5, 'id_user' => 1, 'tgl_data' => now(), 'flag_del' => 0],
                ['id_penugasan' => 6, 'name_tim' => 'Asesor #6', 'wilayah_tugas' => 'Wilayah Penugasan VI', 'kwarrans' => 'KWARRAN JONGGOL, KEMANG, KLAPANUNGGAL, LEUWILIANG', 'order_penugasan' => 6, 'id_user' => 1, 'tgl_data' => now(), 'flag_del' => 0],
                ['id_penugasan' => 7, 'name_tim' => 'Asesor #7', 'wilayah_tugas' => 'Wilayah Penugasan VII', 'kwarrans' => 'KWARRAN LEUWISADENG, MEGAMENDUNG, NANGGUNG, PAMIJAHAN', 'order_penugasan' => 7, 'id_user' => 1, 'tgl_data' => now(), 'flag_del' => 0],
                ['id_penugasan' => 8, 'name_tim' => 'Asesor #8', 'wilayah_tugas' => 'Wilayah Penugasan VIII', 'kwarrans' => 'KWARRAN PARUNG, PARUNG PANJANG, RANCABUNGUR, RUMPIN', 'order_penugasan' => 8, 'id_user' => 1, 'tgl_data' => now(), 'flag_del' => 0],
                ['id_penugasan' => 9, 'name_tim' => 'Asesor #9', 'wilayah_tugas' => 'Wilayah Penugasan IX', 'kwarrans' => 'KWARRAN SUKAJAYA, SUKAMAKMUR, SUKARAJA, TAJURHALANG', 'order_penugasan' => 9, 'id_user' => 1, 'tgl_data' => now(), 'flag_del' => 0],
                ['id_penugasan' => 10, 'name_tim' => 'Asesor #10', 'wilayah_tugas' => 'Wilayah Penugasan X', 'kwarrans' => 'KWARRAN TAMANSARI, TANJUNGSARI, TENJO, TENJOLAYA', 'order_penugasan' => 10, 'id_user' => 1, 'tgl_data' => now(), 'flag_del' => 0],
            ];
            DB::table('app_md_penugasan_asesor')->insert($initial);
        }

        if (Schema::hasTable('app_md_asesor') && ! Schema::hasColumn('app_md_asesor', 'foto_asesor')) {
            Schema::table('app_md_asesor', function (Blueprint $table) {
                $table->string('foto_asesor', 255)->nullable()->after('note_asesor');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('app_md_asesor') && Schema::hasColumn('app_md_asesor', 'foto_asesor')) {
            Schema::table('app_md_asesor', function (Blueprint $table) {
                $table->dropColumn('foto_asesor');
            });
        }

        Schema::dropIfExists('app_md_penugasan_asesor');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('app_md_penugasan_asesor') && ! Schema::hasColumn('app_md_penugasan_asesor', 'id_asesor_user')) {
            Schema::table('app_md_penugasan_asesor', function (Blueprint $table): void {
                $table->integer('id_asesor_user')->nullable()->after('id_user');
                $table->index('id_asesor_user', 'idx_penugasan_asesor_user');
            });
        }

        // Backfill link when legacy base DB (e.g. kwarcab_dbsauran) already contains sauran.asesor1..10
        if (Schema::hasTable('app_md_penugasan_asesor')
            && Schema::hasColumn('app_md_penugasan_asesor', 'id_asesor_user')
            && Schema::hasTable('app_md_user')) {
            $penugasans = DB::table('app_md_penugasan_asesor')
                ->where('flag_del', 0)
                ->whereNull('id_asesor_user')
                ->get(['id_penugasan', 'order_penugasan']);

            foreach ($penugasans as $row) {
                $order = (int) ($row->order_penugasan ?? 0);
                if ($order <= 0) {
                    continue;
                }

                $asesorUserId = DB::table('app_md_user')
                    ->where('login_user', 'sauran.asesor'.$order)
                    ->where('flag_del', 0)
                    ->value('id_user');

                if ($asesorUserId !== null) {
                    DB::table('app_md_penugasan_asesor')
                        ->where('id_penugasan', $row->id_penugasan)
                        ->update(['id_asesor_user' => (int) $asesorUserId]);
                }
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('app_md_penugasan_asesor') && Schema::hasColumn('app_md_penugasan_asesor', 'id_asesor_user')) {
            Schema::table('app_md_penugasan_asesor', function (Blueprint $table): void {
                $table->dropIndex('idx_penugasan_asesor_user');
                $table->dropColumn('id_asesor_user');
            });
        }
    }
};

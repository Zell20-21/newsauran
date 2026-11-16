<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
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

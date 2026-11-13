<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('app_md_bidang') && ! Schema::hasColumn('app_md_bidang', 'group_bidang')) {
            Schema::table('app_md_bidang', function (Blueprint $table) {
                $table->string('group_bidang', 20)->default('bidang_1')->after('code_bidang');
            });

            // Populate existing rows: 1-5 = bidang_1 (60%), 6-16 = bidang_2 (40%)
            DB::table('app_md_bidang')->where('id_bidang', '<=', 5)->update(['group_bidang' => 'bidang_1']);
            DB::table('app_md_bidang')->where('id_bidang', '>', 5)->update(['group_bidang' => 'bidang_2']);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('app_md_bidang') && Schema::hasColumn('app_md_bidang', 'group_bidang')) {
            Schema::table('app_md_bidang', function (Blueprint $table) {
                $table->dropColumn('group_bidang');
            });
        }
    }
};

<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('app_md_predikat')) {
            return;
        }

        $hasZeroRule = DB::table('app_md_predikat')
            ->where('flag_del', 0)
            ->where('min_nilai', '<=', 0)
            ->exists();

        if (! $hasZeroRule) {
            DB::table('app_md_predikat')
                ->where('flag_del', 0)
                ->where('min_nilai', 0.01)
                ->update(['min_nilai' => 0.00]);
        }
    }

    public function down(): void
    {
        // Forward-only adjustment to preserve custom admin edits on rollback.
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('app_md_penilaian')) {
            return;
        }

        Schema::table('app_md_penilaian', function (Blueprint $table): void {
            $table->decimal('jum_nilai0', 12, 2)->default(0)->change();
            $table->decimal('jum_nilai1', 12, 2)->default(0)->change();
        });

        if (! Schema::hasTable('app_md_indikator')) {
            return;
        }

        $bobotByIndicator = DB::table('app_md_indikator')
            ->pluck('bobot_indikator', 'id_indikator')
            ->map(static fn ($val): float => max(0.0, (float) $val))
            ->all();

        DB::transaction(function () use ($bobotByIndicator): void {
            DB::table('app_md_penilaian')
                ->where(function ($q): void {
                    $q->where('val_nilai0', '>', 0)
                        ->orWhere('val_nilai1', '>', 0)
                        ->orWhere('jum_nilai0', '>', 0)
                        ->orWhere('jum_nilai1', '>', 0);
                })
                ->orderBy('id_penilaian')
                ->chunkById(500, function ($rows) use ($bobotByIndicator): void {
                    foreach ($rows as $row) {
                        $bobot = $bobotByIndicator[(int) $row->id_indikator] ?? 0.0;
                        if ($bobot <= 0.0) {
                            continue;
                        }

                        $val0 = max(0.0, (float) ($row->val_nilai0 ?? 0));
                        $val1 = max(0.0, (float) ($row->val_nilai1 ?? 0));
                        $vol0 = round(($val0 * 100.0) / $bobot, 2);
                        $vol1 = round(($val1 * 100.0) / $bobot, 2);

                        DB::table('app_md_penilaian')
                            ->where('id_penilaian', $row->id_penilaian)
                            ->update([
                                'jum_nilai0' => $vol0,
                                'val_nilai0' => round($vol0 * ($bobot / 100.0), 2),
                                'jum_nilai1' => $vol1,
                                'val_nilai1' => round($vol1 * ($bobot / 100.0), 2),
                            ]);
                    }
                }, 'id_penilaian');
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('app_md_penilaian')) {
            return;
        }

        Schema::table('app_md_penilaian', function (Blueprint $table): void {
            $table->integer('jum_nilai0')->default(0)->change();
            $table->integer('jum_nilai1')->default(0)->change();
        });
    }
};

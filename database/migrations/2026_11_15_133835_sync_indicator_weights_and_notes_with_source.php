<?php

use App\Support\SauranData;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('app_md_indikator')) {
            return;
        }

        DB::transaction(function (): void {
            DB::table('app_md_indikator')
                ->where('id_bidang', 3)
                ->where('name_indikator', 'Posting Medsos : Facebook/Tiktok')
                ->update(['name_indikator' => 'Posting Medsos : Facebook/TikTok']);

            DB::table('app_md_indikator')
                ->where('id_bidang', 3)
                ->where('name_indikator', 'Konten Media : Link google drive berita')
                ->update(['name_indikator' => 'Konten Media : Link Google Drive Berita']);

            DB::table('app_md_indikator')
                ->where('id_bidang', 4)
                ->where('name_indikator', 'Pramuka Garuda')
                ->update([
                    'bobot_indikator' => 1000.00,
                    'note_indikator' => 'Berita Acara, SK Tim, Sertifikat',
                ]);

            DB::table('app_md_indikator')
                ->where('id_bidang', 11)
                ->whereIn('order_indikator', [1, 2, 3])
                ->update(['bobot_indikator' => 40.00]);

            $this->recalculateAffectedScores([
                ['id_bidang' => 4, 'orders' => [22], 'bobot' => 1000.0],
                ['id_bidang' => 11, 'orders' => [1, 2, 3], 'bobot' => 40.0],
            ]);
        });

        SauranData::clearLandingCache();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('app_md_indikator')) {
            return;
        }

        DB::transaction(function (): void {
            DB::table('app_md_indikator')
                ->where('id_bidang', 3)
                ->where('name_indikator', 'Posting Medsos : Facebook/TikTok')
                ->update(['name_indikator' => 'Posting Medsos : Facebook/Tiktok']);

            DB::table('app_md_indikator')
                ->where('id_bidang', 3)
                ->where('name_indikator', 'Konten Media : Link Google Drive Berita')
                ->update(['name_indikator' => 'Konten Media : Link google drive berita']);

            DB::table('app_md_indikator')
                ->where('id_bidang', 4)
                ->where('name_indikator', 'Pramuka Garuda')
                ->update([
                    'bobot_indikator' => 100.00,
                    'note_indikator' => 'Surat, Notulen & Dokumentasi',
                ]);

            DB::table('app_md_indikator')
                ->where('id_bidang', 11)
                ->whereIn('order_indikator', [1, 2, 3])
                ->update(['bobot_indikator' => 50.00]);

            $this->recalculateAffectedScores([
                ['id_bidang' => 4, 'orders' => [22], 'bobot' => 100.0],
                ['id_bidang' => 11, 'orders' => [1, 2, 3], 'bobot' => 50.0],
            ]);
        });

        SauranData::clearLandingCache();
    }

    /**
     * @param  array<int, array{id_bidang: int, orders: array<int, int>, bobot: float}>  $specs
     */
    private function recalculateAffectedScores(array $specs): void
    {
        if (! Schema::hasTable('app_md_penilaian')) {
            return;
        }

        foreach ($specs as $spec) {
            $indicatorIds = DB::table('app_md_indikator')
                ->where('id_bidang', $spec['id_bidang'])
                ->whereIn('order_indikator', $spec['orders'])
                ->pluck('id_indikator');

            if ($indicatorIds->isEmpty()) {
                continue;
            }

            $bobot = $spec['bobot'];

            DB::table('app_md_penilaian')
                ->whereIn('id_indikator', $indicatorIds)
                ->update([
                    'val_nilai0' => DB::raw("ROUND(({$bobot} * jum_nilai0) / 100.0, 2)"),
                    'val_nilai1' => DB::raw("ROUND(({$bobot} * jum_nilai1) / 100.0, 2)"),
                ]);
        }
    }
};

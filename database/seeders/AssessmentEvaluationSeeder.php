<?php

namespace Database\Seeders;

use App\Models\Indikator;
use App\Models\Instansi;
use App\Models\Periode;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AssessmentEvaluationSeeder extends Seeder
{
    /**
     * Run the assessment evaluation seeder.
     * Seeds realistic evaluation data for all 40 Kwarrans across all 165 active indicators.
     */
    public function run(): void
    {
        // 1. Ensure Active Period 2026 exists
        $periode2026 = Periode::withoutGlobalScopes()->where('th_periode', 2026)->first();
        if (! $periode2026) {
            $periode2026 = Periode::withoutGlobalScopes()->create([
                'id_periode' => 1,
                'name_periode' => 'Evaluasi Kwartir Ranting Tergiat 2026',
                'th_periode' => 2026,
                'id_user' => 1,
                'tgl_data' => now(),
                'flag_del' => 0,
            ]);
        }

        // Also ensure historical period 2025 exists for testing period switching
        $periode2025 = Periode::withoutGlobalScopes()->where('th_periode', 2025)->first();
        if (! $periode2025) {
            $nextPeriodId = (int) (DB::table('app_md_periode')->max('id_periode') ?? 0) + 1;
            Periode::withoutGlobalScopes()->create([
                'id_periode' => $nextPeriodId,
                'name_periode' => 'Evaluasi Kwartir Ranting Tergiat 2025',
                'th_periode' => 2025,
                'id_user' => 1,
                'tgl_data' => now()->subYear(),
                'flag_del' => 0,
            ]);
        }

        // 2. Fetch Active Kwarrans (40 Rantings)
        $kwarrans = Instansi::withoutGlobalScopes()
            ->where('cat_instansi', 'KWARRAN')
            ->where('status_aktif', 'AKTIF')
            ->where('flag_del', 0)
            ->orderBy('id_instansi')
            ->get();

        if ($kwarrans->isEmpty()) {
            $this->command?->warn('Tidak ada instansi Kwarran aktif ditemukan.');

            return;
        }

        // 3. Fetch Active Indicators (165 indicators across 16 bidangs)
        $indicators = Indikator::withoutGlobalScopes()
            ->where('flag_del', 0)
            ->orderBy('id_bidang')
            ->orderBy('order_indikator')
            ->get();

        if ($indicators->isEmpty()) {
            $this->command?->warn('Tidak ada indikator aktif ditemukan.');

            return;
        }

        // Clean existing evaluation rows for period 2026
        DB::table('app_md_penilaian')
            ->where('id_periode', $periode2026->id_periode)
            ->delete();

        // 4. Assign performance tiers to kwarrans deterministically
        // Top 5: Cibinong, Babakan Madang, Ciawi, Gunung Putri, Sukaraja, etc.
        $rowsToInsert = [];
        $totalKwarrans = $kwarrans->count();

        foreach ($kwarrans as $index => $kwarran) {
            // Tier assignment (0: top 5, 1: 6-18, 2: 19-32, 3: 33-40)
            if ($index < 5) {
                // Tier 1: Unggulan (overall score ~86-94)
                $volBaseMin = 85;
                $volBaseMax = 98;
                $submissionRate = 1.0; // 100% submitted
            } elseif ($index < 18) {
                // Tier 2: Menengah Atas (overall score ~74-85)
                $volBaseMin = 72;
                $volBaseMax = 88;
                $submissionRate = 0.96;
            } elseif ($index < 32) {
                // Tier 3: Menengah Bawah (overall score ~60-73)
                $volBaseMin = 58;
                $volBaseMax = 76;
                $submissionRate = 0.90;
            } else {
                // Tier 4: Berkembang (overall score ~48-62)
                $volBaseMin = 45;
                $volBaseMax = 65;
                $submissionRate = 0.82;
            }

            foreach ($indicators as $indIndex => $indicator) {
                // Determine whether this indicator has been filled by the kwarran
                $isSubmitted = (($indIndex % 10) / 10.0) < $submissionRate;

                if (! $isSubmitted) {
                    // Empty/unsubmitted indicator
                    $rowsToInsert[] = [
                        'id_periode' => (int) $periode2026->id_periode,
                        'id_instansi' => (int) $kwarran->id_instansi,
                        'id_bidang' => (int) $indicator->id_bidang,
                        'id_indikator' => (int) $indicator->id_indikator,
                        'url_eviden' => '',
                        'note_eviden' => '',
                        'jum_nilai0' => 0,
                        'val_nilai0' => 0.00,
                        'jum_nilai1' => 0,
                        'val_nilai1' => 0.00,
                        'note_asesor' => '',
                        'id_user' => 1,
                        'tgl_data' => now(),
                        'flag_del' => 0,
                    ];

                    continue;
                }

                // Deterministic pseudo-random volume variation based on kwarran and indicator id
                $seedFactor = (($kwarran->id_instansi * 17) + ($indicator->id_indikator * 23)) % 21;
                $volMandiri = min(100, max(0, $volBaseMin + $seedFactor));

                // Bobot indikator berupa persentase (%) dan volume tanpa batas maksimal
                $bobot = (float) $indicator->bobot_indikator;
                $valMandiri = round($volMandiri * ($bobot / 100.0), 2);

                // Asesor verification (val_nilai1)
                // In ~75% of cases asesor approves same or -5%, in 25% slight revision or partial approval
                $asesorVariance = (($kwarran->id_instansi + $indicator->id_indikator) % 7) - 3; // -3 to +3
                $volAsesor = min(100, max(0, $volMandiri + $asesorVariance));
                $valAsesor = round($volAsesor * ($bobot / 100.0), 2);

                $noteAsesor = $volAsesor >= 80
                    ? 'Eviden lengkap dan terverifikasi faktual sesuai instrumen.'
                    : ($volAsesor >= 50
                        ? 'Eviden memenuhi syarat dasar; perlu pembaruan SK periodik.'
                        : 'Eviden parsial; catatan perbaikan diteruskan ke kwarran.');

                $rowsToInsert[] = [
                    'id_periode' => (int) $periode2026->id_periode,
                    'id_instansi' => (int) $kwarran->id_instansi,
                    'id_bidang' => (int) $indicator->id_bidang,
                    'id_indikator' => (int) $indicator->id_indikator,
                    'url_eviden' => 'https://drive.google.com/file/d/sauran-eviden-'.$kwarran->id_instansi.'-'.$indicator->id_indikator,
                    'note_eviden' => 'Bukti dukung instrumen penilaian '.$indicator->name_indikator.' terlampir.',
                    'jum_nilai0' => $volMandiri,
                    'val_nilai0' => $valMandiri,
                    'jum_nilai1' => $volAsesor,
                    'val_nilai1' => $valAsesor,
                    'note_asesor' => $noteAsesor,
                    'id_user' => 1,
                    'tgl_data' => now(),
                    'flag_del' => 0,
                ];

                if (count($rowsToInsert) >= 500) {
                    DB::table('app_md_penilaian')->insert($rowsToInsert);
                    $rowsToInsert = [];
                }
            }
        }

        if (! empty($rowsToInsert)) {
            DB::table('app_md_penilaian')->insert($rowsToInsert);
        }

        $totalInserted = DB::table('app_md_penilaian')->where('id_periode', $periode2026->id_periode)->count();
        $this->command?->info("Berhasil menginjeksi {$totalInserted} data evaluasi riil untuk 40 Kwarran se-Kabupaten Bogor.");
    }
}

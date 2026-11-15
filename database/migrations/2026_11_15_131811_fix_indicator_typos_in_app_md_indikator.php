<?php

use App\Support\SauranData;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * @var array<string, string>
     */
    private const NAME_FIXES = [
        'Pembinan Personil' => 'Pembinaan Personil',
        'Singkronisasi Program Kwarcab' => 'Sinkronisasi Program Kwarcab',
        'Laporan Pramuka Peduli: Bakti masyarakat' => 'Laporan Pramuka Peduli: Bakti Masyarakat',
        'Laporan Pramuka Peduli: Rekutmen' => 'Laporan Pramuka Peduli: Rekrutmen',
        'Kegiatan Khusus Life Skill / Kerarifan Lokal' => 'Kegiatan Khusus Life Skill / Kearifan Lokal',
        'Supervisi gugus depan' => 'Supervisi Gugus Depan',
        'PPBN (Pembina dan Peserta didik)' => 'PPBN (Pembina dan Peserta Didik)',
        'Pembentukan dan/atau Perintisan - Adanya komitmen Kwaran dalam membentuk dan atau merintis KP sesuai pedoman yang berlaku' => 'Pembentukan dan/atau Perintisan - Adanya komitmen Kwaran dalam membentuk dan/atau merintis KP sesuai pedoman yang berlaku',
    ];

    /**
     * @var array<string, string>
     */
    private const NOTE_FIXES = [
        'Edaran dan Ekpedisi' => 'Edaran dan Ekspedisi',
        'MoU & Dokementasi' => 'MoU & Dokumentasi',
        'Izajah/Sertifikat/Piagam' => 'Ijazah/Sertifikat/Piagam',
        'Laporan / Izajah/ Sertifikat/ Piagam' => 'Laporan / Ijazah / Sertifikat / Piagam',
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('app_md_indikator')) {
            return;
        }

        DB::transaction(function (): void {
            foreach (self::NAME_FIXES as $wrong => $right) {
                DB::table('app_md_indikator')
                    ->where('name_indikator', $wrong)
                    ->update(['name_indikator' => $right]);
            }

            foreach (self::NOTE_FIXES as $wrong => $right) {
                DB::table('app_md_indikator')
                    ->where('note_indikator', $wrong)
                    ->update(['note_indikator' => $right]);
            }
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
            foreach (self::NAME_FIXES as $wrong => $right) {
                DB::table('app_md_indikator')
                    ->where('name_indikator', $right)
                    ->update(['name_indikator' => $wrong]);
            }

            foreach (self::NOTE_FIXES as $wrong => $right) {
                DB::table('app_md_indikator')
                    ->where('note_indikator', $right)
                    ->update(['note_indikator' => $wrong]);
            }
        });

        SauranData::clearLandingCache();
    }
};

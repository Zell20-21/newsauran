<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasActiveFlag;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class Predikat extends Model
{
    use HasActiveFlag;
    use HasFactory;

    protected $table = 'app_md_predikat';

    protected $primaryKey = 'id_predikat';

    public $timestamps = false;

    protected $fillable = [
        'name_predikat',
        'min_nilai',
        'max_nilai',
        'ket_predikat',
        'id_user',
        'tgl_data',
        'flag_del',
    ];

    protected $casts = [
        'id_predikat' => 'integer',
        'min_nilai' => 'float',
        'max_nilai' => 'float',
        'id_user' => 'integer',
        'flag_del' => 'integer',
    ];

    /**
     * @return list<array{name_predikat: string, min_nilai: float, max_nilai: float, ket_predikat: string}>
     */
    public static function defaultDefinitions(): array
    {
        return [
            [
                'name_predikat' => 'Tergiat Utama',
                'min_nilai' => 85.00,
                'max_nilai' => 100.00,
                'ket_predikat' => 'Kualifikasi Sangat Baik',
            ],
            [
                'name_predikat' => 'Tergiat Madya',
                'min_nilai' => 70.00,
                'max_nilai' => 84.99,
                'ket_predikat' => 'Kualifikasi Baik',
            ],
            [
                'name_predikat' => 'Tergiat Pratama',
                'min_nilai' => 55.00,
                'max_nilai' => 69.99,
                'ket_predikat' => 'Kualifikasi Cukup',
            ],
            [
                'name_predikat' => 'Kurang',
                'min_nilai' => 0.00,
                'max_nilai' => 54.99,
                'ket_predikat' => 'Perlu Pembinaan',
            ],
        ];
    }

    /**
     * Ensure table exists on environments deployed without CLI migration access.
     * Skips DDL when inside an active transaction to preserve transaction integrity.
     */
    public static function ensureTableReady(): bool
    {
        try {
            if (Schema::hasTable('app_md_predikat')) {
                return true;
            }

            if (DB::transactionLevel() > 0) {
                return false;
            }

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

            self::seedDefaultsIfEmpty();

            return true;
        } catch (\Throwable) {
            return false;
        }
    }

    public static function seedDefaultsIfEmpty(): void
    {
        if (! Schema::hasTable('app_md_predikat')) {
            return;
        }

        if (DB::table('app_md_predikat')->count() > 0) {
            return;
        }

        $now = now()->format('Y-m-d H:i:s');
        $rows = array_map(fn (array $def): array => [
            'name_predikat' => $def['name_predikat'],
            'min_nilai' => $def['min_nilai'],
            'max_nilai' => $def['max_nilai'],
            'ket_predikat' => $def['ket_predikat'],
            'id_user' => 1,
            'tgl_data' => $now,
            'flag_del' => 0,
        ], self::defaultDefinitions());

        DB::table('app_md_predikat')->insert($rows);
    }

    public static function badgeClassForMin(float $minNilai): string
    {
        if ($minNilai >= 85.0) {
            return 'bg-emerald-100 text-emerald-800 border-emerald-200';
        }
        if ($minNilai >= 70.0) {
            return 'bg-emerald-50 text-emerald-700 border-emerald-200';
        }
        if ($minNilai >= 55.0) {
            return 'bg-amber-50 text-amber-800 border-amber-200';
        }

        return 'bg-stone-100 text-stone-700 border-stone-200';
    }

    /**
     * @return array{
     *     id: int,
     *     name: string,
     *     min_nilai: float,
     *     max_nilai: float|null,
     *     min_formatted: string,
     *     max_formatted: string|null,
     *     range_label: string,
     *     keterangan: string,
     *     badge_class: string
     * }
     */
    public static function formatRecord(object $row): array
    {
        $min = round((float) $row->min_nilai, 2);
        $max = $row->max_nilai !== null ? round((float) $row->max_nilai, 2) : null;
        $minFormatted = number_format($min, 2, '.', '');
        $maxFormatted = $max !== null ? number_format($max, 2, '.', '') : null;

        return [
            'id' => (int) $row->id_predikat,
            'name' => (string) $row->name_predikat,
            'min_nilai' => $min,
            'max_nilai' => $max,
            'min_formatted' => $minFormatted,
            'max_formatted' => $maxFormatted,
            'range_label' => $maxFormatted !== null ? "{$minFormatted} - {$maxFormatted}" : ">= {$minFormatted}",
            'keterangan' => (string) ($row->ket_predikat ?? ''),
            'badge_class' => self::badgeClassForMin($min),
        ];
    }

    /**
     * @return list<array{
     *     id: int,
     *     name: string,
     *     min_nilai: float,
     *     max_nilai: float|null,
     *     min_formatted: string,
     *     max_formatted: string|null,
     *     range_label: string,
     *     keterangan: string,
     *     badge_class: string
     * }>
     */
    public static function activeRules(): array
    {
        if (! self::ensureTableReady()) {
            return array_values(array_map(
                fn (array $def, int $idx): array => self::formatRecord((object) [
                    'id_predikat' => $idx + 1,
                    'name_predikat' => $def['name_predikat'],
                    'min_nilai' => $def['min_nilai'],
                    'max_nilai' => $def['max_nilai'],
                    'ket_predikat' => $def['ket_predikat'],
                ]),
                self::defaultDefinitions(),
                array_keys(self::defaultDefinitions()),
            ));
        }

        return DB::table('app_md_predikat')
            ->where('flag_del', 0)
            ->orderByRaw('CASE WHEN max_nilai IS NULL THEN 1 ELSE 0 END DESC')
            ->orderByDesc('max_nilai')
            ->orderByDesc('min_nilai')
            ->orderBy('id_predikat')
            ->get()
            ->map(fn (object $row): array => self::formatRecord($row))
            ->values()
            ->all();
    }

    /**
     * Evaluate predikat strictly from configured score ranges starting at 0.00.
     *
     * @param  list<array<string, mixed>>|null  $rules
     * @return array{predikat: string, predikat_short: string, badge_class: string, zone_badge: string, has_predikat: bool}
     */
    public static function resolveForScore(float $score, ?array $rules = null): array
    {
        $rounded = round($score, 2);
        if ($rounded < 0.0) {
            return [
                'predikat' => 'Belum Dinilai',
                'predikat_short' => 'Belum Dinilai',
                'badge_class' => 'bg-stone-100 text-stone-600 border-stone-200',
                'zone_badge' => 'Belum Dinilai',
                'has_predikat' => false,
            ];
        }

        $activeRules = $rules ?? self::activeRules();
        $scoreBp = (int) round($rounded * 100);

        foreach ($activeRules as $rule) {
            $minBp = (int) round(((float) ($rule['min_nilai'] ?? 0)) * 100);
            $maxRaw = $rule['max_nilai'] ?? null;
            $maxBp = $maxRaw !== null ? (int) round(((float) $maxRaw) * 100) : PHP_INT_MAX;

            if ($scoreBp >= $minBp && $scoreBp <= $maxBp) {
                $name = (string) ($rule['name'] ?? 'Belum Dinilai');
                $ket = trim((string) ($rule['keterangan'] ?? ''));

                return [
                    'predikat' => $name,
                    'predikat_short' => $name,
                    'badge_class' => (string) ($rule['badge_class'] ?? self::badgeClassForMin((float) ($rule['min_nilai'] ?? 0))),
                    'zone_badge' => $ket !== '' ? $ket : $name,
                    'has_predikat' => true,
                ];
            }
        }

        return [
            'predikat' => 'Belum Dinilai',
            'predikat_short' => 'Belum Dinilai',
            'badge_class' => 'bg-stone-100 text-stone-600 border-stone-200',
            'zone_badge' => 'Belum Dinilai',
            'has_predikat' => false,
        ];
    }
}

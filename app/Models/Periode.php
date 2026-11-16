<?php

namespace App\Models;

use App\Models\Concerns\HasActiveFlag;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class Periode extends Model
{
    use HasActiveFlag;

    protected $table = 'app_md_periode';

    protected $primaryKey = 'id_periode';

    public $timestamps = false;

    protected $fillable = [
        'id_periode',
        'name_periode',
        'th_periode',
        'id_user',
        'tgl_data',
        'flag_del',
    ];

    protected function casts(): array
    {
        return [
            'th_periode' => 'integer',
            'tgl_data' => 'datetime',
            'flag_del' => 'boolean',
        ];
    }

    public function penilaians(): HasMany
    {
        return $this->hasMany(Penilaian::class, 'id_periode', 'id_periode');
    }

    /**
     * Resolve active assessment periods and pick either requested year or current active year.
     *
     * @return array{
     *   periods: Collection<int, object>,
     *   active: object|null,
     *   selected: object|null,
     *   activeYear: int,
     *   selectedYear: int,
     *   options: list<array{id_periode: int, name_periode: string, th_periode: int, is_active: bool, is_selected: bool}>
     * }
     */
    public static function resolveWithAvailable(?int $requestedYear = null): array
    {
        $periods = DB::table('app_md_periode')
            ->where('flag_del', 0)
            ->orderByDesc('th_periode')
            ->orderByDesc('id_periode')
            ->get();

        $calendarYear = (int) date('Y');
        $configYear = (int) SysConfig::getPeriodeYear((string) $calendarYear);

        // Prefer configured/current year in DB so future planning rows (e.g. 2027) do not shadow active year.
        $activePeriod = $periods->first(fn (object $p): bool => (int) $p->th_periode === $calendarYear && $configYear === $calendarYear)
            ?? $periods->first(fn (object $p): bool => (int) $p->th_periode === $configYear)
            ?? $periods->first(fn (object $p): bool => (int) $p->th_periode === $calendarYear)
            ?? $periods->first();

        $selectedPeriod = null;
        if ($requestedYear !== null && $requestedYear > 0) {
            $selectedPeriod = $periods->first(fn (object $p): bool => (int) $p->th_periode === $requestedYear);
        }
        $selectedPeriod ??= $activePeriod;

        $activeYear = $activePeriod ? (int) $activePeriod->th_periode : $calendarYear;
        $selectedYear = $selectedPeriod ? (int) $selectedPeriod->th_periode : $activeYear;

        $options = $periods->map(fn (object $p): array => [
            'id_periode' => (int) $p->id_periode,
            'name_periode' => (string) ($p->name_periode ?? ('Periode '.$p->th_periode)),
            'th_periode' => (int) $p->th_periode,
            'is_active' => (int) $p->th_periode === $activeYear,
            'is_selected' => (int) $p->th_periode === $selectedYear,
        ])->values()->all();

        return [
            'periods' => $periods,
            'active' => $activePeriod,
            'selected' => $selectedPeriod,
            'activeYear' => $activeYear,
            'selectedYear' => $selectedYear,
            'options' => $options,
        ];
    }
}

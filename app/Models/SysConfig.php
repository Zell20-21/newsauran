<?php

namespace App\Models;

use App\Models\Concerns\HasActiveFlag;
use Illuminate\Database\Eloquent\Model;

class SysConfig extends Model
{
    use HasActiveFlag;

    protected $table = 'app_sys_config';

    protected $primaryKey = 'id_config';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'id_config',
        'name_config',
        'value_config',
        'comt_config',
        'id_user',
        'tgl_data',
        'flag_del',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id_config' => 'integer',
        'id_user' => 'integer',
        'flag_del' => 'integer',
    ];

    public static function getValue(string $name, ?string $default = null): ?string
    {
        return static::query()
            ->where('name_config', $name)
            ->value('value_config') ?? $default;
    }

    public static function isEntryModeOpen(): bool
    {
        return static::getValue('ENTRY_MODE', '1') === '1';
    }

    public static function isVerifikasiModeOpen(): bool
    {
        return static::getValue('VERIFIKASI_MODE', '1') === '1';
    }

    public static function getPeriodeYear(?string $default = null): string
    {
        return static::getValue('TH_PERIODE', $default ?? date('Y')) ?? date('Y');
    }
}

<?php

namespace App\Models;

use App\Models\Concerns\HasActiveFlag;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
}

<?php

namespace App\Models;

use App\Models\Concerns\HasActiveFlag;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Indikator extends Model
{
    use HasActiveFlag;

    protected $table = 'app_md_indikator';

    protected $primaryKey = 'id_indikator';

    public $timestamps = false;

    protected $fillable = [
        'id_indikator',
        'id_bidang',
        'order_indikator',
        'name_indikator',
        'note_indikator',
        'bobot_indikator',
        'id_user',
        'tgl_data',
        'flag_del',
    ];

    protected function casts(): array
    {
        return [
            'order_indikator' => 'integer',
            'bobot_indikator' => 'decimal:2',
            'tgl_data' => 'datetime',
            'flag_del' => 'boolean',
        ];
    }

    public function bidang(): BelongsTo
    {
        return $this->belongsTo(Bidang::class, 'id_bidang', 'id_bidang');
    }

    public function penilaians(): HasMany
    {
        return $this->hasMany(Penilaian::class, 'id_indikator', 'id_indikator');
    }
}

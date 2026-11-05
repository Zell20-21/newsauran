<?php

namespace App\Models;

use App\Models\Concerns\HasActiveFlag;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penilaian extends Model
{
    use HasActiveFlag;

    protected $table = 'app_md_penilaian';

    protected $primaryKey = 'id_penilaian';

    public $timestamps = false;

    protected $fillable = [
        'id_penilaian',
        'id_periode',
        'id_instansi',
        'id_bidang',
        'id_indikator',
        'url_eviden',
        'note_eviden',
        'jum_nilai0',
        'val_nilai0',
        'jum_nilai1',
        'val_nilai1',
        'note_asesor',
        'id_user',
        'tgl_data',
        'flag_del',
    ];

    protected function casts(): array
    {
        return [
            'jum_nilai0' => 'integer',
            'val_nilai0' => 'decimal:2',
            'jum_nilai1' => 'integer',
            'val_nilai1' => 'decimal:2',
            'tgl_data' => 'datetime',
            'flag_del' => 'boolean',
        ];
    }

    public function instansi(): BelongsTo
    {
        return $this->belongsTo(Instansi::class, 'id_instansi', 'id_instansi');
    }

    public function indikator(): BelongsTo
    {
        return $this->belongsTo(Indikator::class, 'id_indikator', 'id_indikator');
    }

    public function bidang(): BelongsTo
    {
        return $this->belongsTo(Bidang::class, 'id_bidang', 'id_bidang');
    }

    public function periode(): BelongsTo
    {
        return $this->belongsTo(Periode::class, 'id_periode', 'id_periode');
    }
}

<?php

namespace App\Models;

use App\Models\Concerns\HasActiveFlag;
use Illuminate\Database\Eloquent\Model;

class PenugasanAsesor extends Model
{
    use HasActiveFlag;

    protected $table = 'app_md_penugasan_asesor';

    protected $primaryKey = 'id_penugasan';

    public $timestamps = false;

    protected $fillable = [
        'id_penugasan',
        'name_tim',
        'wilayah_tugas',
        'kwarrans',
        'order_penugasan',
        'id_user',
        'id_asesor_user',
        'tgl_data',
        'flag_del',
    ];

    protected function casts(): array
    {
        return [
            'order_penugasan' => 'integer',
            'id_asesor_user' => 'integer',
            'tgl_data' => 'datetime',
            'flag_del' => 'boolean',
        ];
    }
}

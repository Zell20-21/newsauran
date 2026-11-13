<?php

namespace App\Models;

use App\Models\Concerns\HasActiveFlag;
use Illuminate\Database\Eloquent\Model;

class Asesor extends Model
{
    use HasActiveFlag;

    protected $table = 'app_md_asesor';

    protected $primaryKey = 'id_asesor';

    public $timestamps = false;

    protected $fillable = [
        'id_asesor',
        'name_asesor',
        'jab_asesor',
        'note_asesor',
        'foto_asesor',
        'id_user',
        'tgl_data',
        'flag_del',
    ];

    protected function casts(): array
    {
        return [
            'tgl_data' => 'datetime',
            'flag_del' => 'boolean',
        ];
    }
}

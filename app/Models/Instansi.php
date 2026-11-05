<?php

namespace App\Models;

use App\Models\Concerns\HasActiveFlag;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Instansi extends Model
{
    use HasActiveFlag;

    protected $table = 'app_md_instansi';

    protected $primaryKey = 'id_instansi';

    public $timestamps = false;

    protected $fillable = [
        'id_instansi',
        'name_instansi',
        'comt_instansi',
        'cat_instansi',
        'id_panduwil',
        'addr_instansi',
        'id_kec',
        'telp_instansi',
        'mail_instansi',
        'masabakti_start',
        'masabakti_end',
        'no_sk',
        'tgl_sk',
        'status_aktif',
        'media_fb',
        'media_ig',
        'media_yt',
        'media_x',
        'media_tiktok',
        'gps_lat',
        'gps_long',
        'nama_oprdata',
        'telp_oprdata',
        'nama_oprsosmed',
        'telp_oprsosmed',
        'code_instansi',
        'st_pswd',
        'id_user',
        'tgl_data',
        'flag_del',
    ];

    protected function casts(): array
    {
        return [
            'tgl_sk' => 'datetime',
            'tgl_data' => 'datetime',
            'flag_del' => 'boolean',
        ];
    }

    public function penilaians(): HasMany
    {
        return $this->hasMany(Penilaian::class, 'id_instansi', 'id_instansi');
    }
}

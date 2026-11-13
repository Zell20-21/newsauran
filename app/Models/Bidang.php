<?php

namespace App\Models;

use App\Models\Concerns\HasActiveFlag;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bidang extends Model
{
    use HasActiveFlag;

    protected $table = 'app_md_bidang';

    protected $primaryKey = 'id_bidang';

    public $timestamps = false;

    protected $fillable = [
        'id_bidang',
        'name_bidang',
        'code_bidang',
        'group_bidang',
        'bobot_bidang',
        'order_bidang',
        'id_user',
        'tgl_data',
        'flag_del',
    ];

    protected function casts(): array
    {
        return [
            'bobot_bidang' => 'decimal:2',
            'order_bidang' => 'integer',
            'tgl_data' => 'datetime',
            'flag_del' => 'boolean',
        ];
    }

    public function indikators(): HasMany
    {
        return $this->hasMany(Indikator::class, 'id_bidang', 'id_bidang')->orderBy('order_indikator', 'asc');
    }
}

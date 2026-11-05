<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bidang extends Model
{
    protected $table = 'app_md_bidang';

    protected $primaryKey = 'id_bidang';

    public $timestamps = false;

    protected $guarded = [];

    protected static function booted(): void
    {
        static::addGlobalScope('active', function (Builder $builder) {
            $builder->where('flag_del', 0);
        });
    }

    public function indikators(): HasMany
    {
        return $this->hasMany(Indikator::class, 'id_bidang', 'id_bidang')->orderBy('order_indikator', 'asc');
    }
}

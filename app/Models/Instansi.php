<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Instansi extends Model
{
    protected $table = 'app_md_instansi';

    protected $primaryKey = 'id_instansi';

    public $timestamps = false;

    protected $guarded = [];

    protected static function booted(): void
    {
        static::addGlobalScope('active', function (Builder $builder) {
            $builder->where('flag_del', 0);
        });
    }

    public function penilaians(): HasMany
    {
        return $this->hasMany(Penilaian::class, 'id_instansi', 'id_instansi');
    }
}

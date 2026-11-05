<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Asesor extends Model
{
    protected $table = 'app_md_asesor';

    protected $primaryKey = 'id_asesor';

    public $timestamps = false;

    protected $guarded = [];

    protected static function booted(): void
    {
        static::addGlobalScope('active', function (Builder $builder) {
            $builder->where('flag_del', 0);
        });
    }
}

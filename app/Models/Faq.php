<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasActiveFlag;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use HasActiveFlag;

    public const MAX_ACTIVE_FAQS = 10;

    protected $table = 'app_md_faq';

    protected $primaryKey = 'id_faq';

    public $timestamps = false;

    protected $fillable = [
        'order_faq',
        'question_faq',
        'answer_faq',
        'id_user',
        'tgl_data',
        'flag_del',
    ];

    protected $casts = [
        'id_faq' => 'integer',
        'order_faq' => 'integer',
        'id_user' => 'integer',
        'flag_del' => 'integer',
    ];
}

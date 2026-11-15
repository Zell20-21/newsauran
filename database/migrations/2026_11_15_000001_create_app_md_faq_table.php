<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('app_md_faq')) {
            Schema::create('app_md_faq', function (Blueprint $table): void {
                $table->increments('id_faq');
                $table->unsignedTinyInteger('order_faq')->default(1);
                $table->string('question_faq', 255);
                $table->text('answer_faq');
                $table->integer('id_user')->nullable();
                $table->string('tgl_data', 30)->nullable();
                $table->tinyInteger('flag_del')->default(0);

                $table->index(['flag_del', 'order_faq']);
            });
        }

        if (DB::table('app_md_faq')->count() === 0) {
            $defaultFaqs = config('sauran.faqs', []);
            if (is_array($defaultFaqs) && $defaultFaqs !== []) {
                $now = now()->format('Y-m-d H:i:s');
                $rows = [];
                foreach (array_slice(array_values($defaultFaqs), 0, 10) as $idx => $faq) {
                    $question = trim((string) ($faq['q'] ?? ''));
                    $answer = trim((string) ($faq['a'] ?? ''));
                    if ($question === '' || $answer === '') {
                        continue;
                    }
                    $rows[] = [
                        'order_faq' => $idx + 1,
                        'question_faq' => $question,
                        'answer_faq' => $answer,
                        'id_user' => 1,
                        'tgl_data' => $now,
                        'flag_del' => 0,
                    ];
                }
                if ($rows !== []) {
                    DB::table('app_md_faq')->insert($rows);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('app_md_faq');
    }
};

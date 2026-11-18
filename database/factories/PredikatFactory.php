<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Predikat;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Predikat>
 */
class PredikatFactory extends Factory
{
    protected $model = Predikat::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $min = fake()->randomFloat(2, 10, 70);

        return [
            'name_predikat' => 'Predikat '.fake()->unique()->lexify('???'),
            'min_nilai' => $min,
            'max_nilai' => round($min + 10.0, 2),
            'ket_predikat' => fake()->sentence(3),
            'id_user' => 1,
            'tgl_data' => now()->format('Y-m-d H:i:s'),
            'flag_del' => 0,
        ];
    }
}

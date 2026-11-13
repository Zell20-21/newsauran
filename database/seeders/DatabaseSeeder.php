<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            SauranDatabaseSeeder::class,
        ]);

        // Seeder evaluasi dummy hanya dijalankan pada environment local dan testing
        if (app()->environment('local', 'testing')) {
            $this->call([
                AssessmentEvaluationSeeder::class,
            ]);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\User;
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
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        Student::firstOrCreate(
            ['email' => 'ana.garcia@ejemplo.com'],
            [
                'name' => 'Ana',
                'surname' => 'García',
                'phone' => '600111222',
                'date_of_birth' => '2000-05-10',
            ]
        );

        Student::firstOrCreate(
            ['email' => 'carlos.lopez@ejemplo.com'],
            [
                'name' => 'Carlos',
                'surname' => 'López',
                'phone' => '600333444',
                'date_of_birth' => '1999-11-22',
            ]
        );
    }
}

<?php

namespace Database\Factories;

use App\Models\Mahasiswa;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Mahasiswa>
 */
class MahasiswaFactory extends Factory
{
    protected $model = Mahasiswa::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nim' => fake()->unique()->numerify('2026######'),
            'nama' => fake()->name(),
            'jurusan' => fake()->randomElement(['Teknik Informatika', 'Sistem Informasi', 'Teknologi Informasi', 'Teknik Komputer']),
            'email' => fake()->unique()->safeEmail(),
        ];
    }
}

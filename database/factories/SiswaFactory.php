<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Siswa>
 */
class SiswaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'wali_id' => fake()->randomElement(User::where('role', 'walimurid')->pluck('id')->toArray()),
            'wali_status' => 'ok',
            'nama' => fake()->name(),
            'nisn' => fake()->numberBetween(1000000000, 9999999999),
            'nama_kelas' => fake()->randomElement(['Ibnu Khaldun', 'Ibnu Sina', 'Al-khawarizmi']),
            'kelas' => fake()->randomElement(['1', '2', '3', '4', '5', '6']),
            'angkatan' => fake()->randomElement(['2022', '2023', '2024']),
            'user_id' => 1,
            'biaya_id' => 2
        ];
    }
}

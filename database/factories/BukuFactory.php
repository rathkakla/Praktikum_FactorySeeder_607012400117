<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Perpustakaan;

class BukuFactory extends Factory
{
    public function definition()
    {
        return [
            'judul' => $this->faker->sentence(3),
            'penulis' => $this->faker->name,
            'tahun_terbit' => $this->faker->year,
            'perpustakaan_id' => Perpustakaan::factory(),
        ];
    }
}

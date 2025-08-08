<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Location>
 */
class LocationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Daftar kategori yang mungkin untuk dipilih secara acak
        $categories = ['Laboratorium', 'Parkiran', 'Taman', 'Fasilitas', 'Administratif', 'Bangunan'];

        return [
            // Menghasilkan nama perusahaan sebagai nama lokasi
            'name_location' => $this->faker->company(),
            
            // Memilih salah satu elemen secara acak dari array $categories
            'category' => $this->faker->randomElement($categories),
            
            // Menghasilkan satu paragraf teks sebagai deskripsi
            'description' => $this->faker->paragraph(),
        ];
    }
}

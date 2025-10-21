<?php

namespace Database\Factories;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Buku>
 */
class BukuFactory extends Factory
{
    protected $model = Buku::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $stok = $this->faker->numberBetween(5, 50);

        return [
            'judul' => $this->faker->unique()->sentence(3),
            'pengarang' => $this->faker->name(),
            'penerbit' => $this->faker->company(),
            'tahun_terbit' => $this->faker->year(),
            'isbn' => $this->faker->unique()->isbn13(),
            'kategori_id' => Kategori::factory(),
            'stok' => $stok,
            'stok_tersedia' => $this->faker->numberBetween(0, $stok),
            'deskripsi' => $this->faker->paragraph(),
            'cover_image' => null,
        ];
    }
}

<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoris = Kategori::all();

        if ($kategoris->isEmpty()) {
            $this->command->info('Jalankan KategoriSeeder terlebih dahulu!');
            return;
        }

        foreach ($kategoris as $kategori) {
            Buku::factory(5)
                ->state(['kategori_id' => $kategori->id])
                ->create();
        }
    }
}

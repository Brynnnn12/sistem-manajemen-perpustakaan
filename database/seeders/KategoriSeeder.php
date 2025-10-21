<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoris = [
            ['nama' => 'Fiksi', 'deskripsi' => 'Buku cerita fiksi dan novel'],
            ['nama' => 'Non-Fiksi', 'deskripsi' => 'Buku pengetahuan dan referensi'],
            ['nama' => 'Pemrograman', 'deskripsi' => 'Buku tentang pemrograman dan teknologi'],
            ['nama' => 'Seni & Desain', 'deskripsi' => 'Buku tentang seni dan desain grafis'],
            ['nama' => 'Bisnis', 'deskripsi' => 'Buku tentang bisnis dan entrepreneurship'],
            ['nama' => 'Pendidikan', 'deskripsi' => 'Buku pendidikan untuk semua tingkat'],
            ['nama' => 'Kesehatan', 'deskripsi' => 'Buku tentang kesehatan dan wellness'],
            ['nama' => 'Sejarah', 'deskripsi' => 'Buku tentang sejarah dan peradaban'],
        ];

        foreach ($kategoris as $kategori) {
            Kategori::create([
                'nama' => $kategori['nama'],
                'deskripsi' => $kategori['deskripsi'],
                'slug' => \Illuminate\Support\Str::slug($kategori['nama']),
            ]);
        }
    }
}

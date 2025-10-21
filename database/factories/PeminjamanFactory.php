<?php

namespace Database\Factories;

use App\Models\Peminjaman;
use App\Models\Member;
use App\Models\Buku;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Peminjaman>
 */
class PeminjamanFactory extends Factory
{
    protected $model = Peminjaman::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $tanggalPinjam = $this->faker->dateTimeBetween('-3 months', 'now');
        $tanggalKembaliRencana = $this->faker->dateTimeBetween($tanggalPinjam, '+30 days');

        return [
            'member_id' => Member::factory(),
            'buku_id' => Buku::factory(),
            'tanggal_pinjam' => $tanggalPinjam,
            'tanggal_kembali_rencana' => $tanggalKembaliRencana,
            'tanggal_kembali_aktual' => null,
            'status' => 'dipinjam',
            'catatan' => null,
        ];
    }

    /**
     * State: returned loan
     */
    public function returned()
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'dikembalikan',
            'tanggal_kembali_aktual' => $this->faker->dateTimeBetween(
                $attributes['tanggal_pinjam'],
                $attributes['tanggal_kembali_rencana']
            ),
        ]);
    }

    /**
     * State: overdue loan
     */
    public function overdue()
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'dipinjam',
            'tanggal_kembali_rencana' => $this->faker->dateTimeBetween('-30 days', '-1 days'),
        ]);
    }
}

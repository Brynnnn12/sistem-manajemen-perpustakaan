<?php

namespace Database\Factories;

use App\Models\Denda;
use App\Models\Member;
use App\Models\Peminjaman;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Denda>
 */
class DendaFactory extends Factory
{
    protected $model = Denda::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'member_id' => Member::factory(),
            'peminjaman_id' => Peminjaman::factory(),
            'jumlah' => $this->faker->numberBetween(10000, 100000),
            'status' => $this->faker->randomElement(['belum_lunas', 'lunas']),
            'tanggal_pembayaran' => $this->faker->optional()->dateTimeBetween('-1 month', 'now'),
            'bukti_pembayaran' => null,
            'catatan' => null,
        ];
    }

    /**
     * State: unpaid penalty
     */
    public function unpaid()
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'belum_lunas',
            'tanggal_pembayaran' => null,
        ]);
    }

    /**
     * State: paid penalty
     */
    public function paid()
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'lunas',
            'tanggal_pembayaran' => $this->faker->dateTime(),
        ]);
    }
}

<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Member;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Member>
 */
class MemberFactory extends Factory
{
    protected $model = Member::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'nomor_identitas' => $this->faker->unique()->numerify('############'),
            'alamat' => $this->faker->address(),
            'telepon' => $this->faker->phoneNumber(),
            'tanggal_daftar' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'status' => $this->faker->randomElement(['aktif', 'nonaktif']),
        ];
    }

    /**
     * State: active member
     */
    public function active()
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'aktif',
        ]);
    }

    /**
     * State: inactive member
     */
    public function inactive()
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'nonaktif',
        ]);
    }
}

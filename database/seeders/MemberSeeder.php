<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 10 active members
        Member::factory(10)
            ->active()
            ->create();

        // Create 5 inactive members
        Member::factory(5)
            ->inactive()
            ->create();
    }
}

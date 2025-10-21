<?php

namespace Database\Seeders;

use App\Models\Peminjaman;
use App\Models\Denda;
use Illuminate\Database\Seeder;

class PeminjamanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 20 active loans
        $activeLoanss = Peminjaman::factory(20)
            ->state(['status' => 'dipinjam'])
            ->create();

        // Create 15 returned loans
        Peminjaman::factory(15)
            ->returned()
            ->create();

        // Create 5 overdue loans
        $overdueLoans = Peminjaman::factory(5)
            ->overdue()
            ->create();

        // Create penalties for overdue loans
        foreach ($overdueLoans as $loan) {
            if (!$loan->denda) {
                Denda::factory()
                    ->unpaid()
                    ->state([
                        'member_id' => $loan->member_id,
                        'peminjaman_id' => $loan->id,
                    ])
                    ->create();
            }
        }

        // Create some other penalties
        Denda::factory(10)
            ->create();
    }
}

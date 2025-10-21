<?php

namespace App\Services;

use App\Repositories\PeminjamanRepository;
use App\Repositories\BukuRepository;
use App\Repositories\DendaRepository;
use App\Models\Member;
use Exception;

class PeminjamanService
{
    /**
     * Constructor
     */
    public function __construct(
        private PeminjamanRepository $peminjamanRepo,
        private BukuRepository $bukuRepo,
        private DendaRepository $dendaRepo,
    ) {}

    /**
     * Create loan
     */
    public function createLoan(int $memberId, int $bukuId, int $durationDays = 14)
    {
        $member = Member::find($memberId);
        if (!$member || !$member->isActive()) {
            throw new Exception('Member tidak aktif atau tidak ditemukan.');
        }

        if ($member->hasUnpaidPenalties()) {
            throw new Exception('Member memiliki denda yang belum dibayar.');
        }

        $buku = $this->bukuRepo->findOrFail($bukuId);
        if (!$buku->isAvailable()) {
            throw new Exception('Buku tidak tersedia.');
        }

        // Create loan
        $peminjaman = $this->peminjamanRepo->create([
            'member_id' => $memberId,
            'buku_id' => $bukuId,
            'tanggal_pinjam' => now()->toDateString(),
            'tanggal_kembali_rencana' => now()->addDays($durationDays)->toDateString(),
            'status' => 'dipinjam',
        ]);

        // Decrease available stock
        $buku->decrementStock();

        return $peminjaman;
    }

    /**
     * Return loan
     */
    public function returnLoan(int $loanId, int $dailyPenaltyRate = 5000)
    {
        $peminjaman = $this->peminjamanRepo->findOrFail($loanId);

        if ($peminjaman->status !== 'dipinjam') {
            throw new Exception('Peminjaman sudah dikembalikan atau tidak valid.');
        }

        // Calculate penalty if overdue
        $penaltyAmount = $peminjaman->calculatePenaltyAmount($dailyPenaltyRate);

        // Mark as returned
        $peminjaman->markAsReturned();

        // Increase available stock
        $peminjaman->buku->incrementStock();

        // Create penalty record if there's a penalty
        if ($penaltyAmount > 0) {
            $this->dendaRepo->create([
                'member_id' => $peminjaman->member_id,
                'peminjaman_id' => $peminjaman->id,
                'jumlah' => $penaltyAmount,
                'status' => 'belum_lunas',
            ]);
        }

        return $peminjaman;
    }

    /**
     * Get overdue loans
     */
    public function getOverdueLoans()
    {
        return $this->peminjamanRepo->getOverdue();
    }

    /**
     * Get statistics
     */
    public function getStatistics()
    {
        return $this->peminjamanRepo->getStatistics();
    }
}

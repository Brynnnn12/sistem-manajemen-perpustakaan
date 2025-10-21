<?php

namespace App\Services;

use App\Repositories\DendaRepository;
use App\Models\Denda;
use Exception;

class DendaService
{
    /**
     * Constructor
     */
    public function __construct(private DendaRepository $dendaRepo) {}

    /**
     * Mark penalty as paid
     */
    public function markAsPaid(int $dendaId, ?string $buktiPembayaran = null): Denda
    {
        $denda = $this->dendaRepo->findOrFail($dendaId);

        if ($denda->isPaid()) {
            throw new Exception('Denda sudah dibayar.');
        }

        $denda->bukti_pembayaran = $buktiPembayaran;
        $denda->markAsPaid();

        return $denda;
    }

    /**
     * Get member's outstanding penalties
     */
    public function getMemberOutstandingPenalties(int $memberId)
    {
        return [
            'total' => $this->dendaRepo->getMemberTotalUnpaid($memberId),
            'penalties' => $this->dendaRepo->getMemberUnpaidPenalties($memberId),
        ];
    }

    /**
     * Get statistics
     */
    public function getStatistics()
    {
        return $this->dendaRepo->getStatistics();
    }

    /**
     * Send reminder for unpaid penalties
     */
    public function sendUnpaidReminders()
    {
        $unpaidPenalties = $this->dendaRepo->getUnpaid();

        foreach ($unpaidPenalties as $penalty) {
            // Send reminder to member
            // This would typically use a notification class
        }

        return $unpaidPenalties->count();
    }
}

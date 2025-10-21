<?php

namespace App\Services;

use App\Repositories\MemberRepository;
use App\Models\Member;

class MemberService
{
    /**
     * Constructor
     */
    public function __construct(private MemberRepository $memberRepo) {}

    /**
     * Get member by user id
     */
    public function getMemberByUserId(int $userId): ?Member
    {
        return $this->memberRepo->findByUserId($userId);
    }

    /**
     * Get member with all relationships
     */
    public function getMemberDetails(int $memberId)
    {
        $member = $this->memberRepo->findOrFail($memberId);

        return [
            'member' => $member,
            'active_loans' => $member->activeLoanCount(),
            'unpaid_penalties' => $member->unpaidPenalties(),
            'has_unpaid_penalties' => $member->hasUnpaidPenalties(),
            'total_loans' => $member->peminjamans()->count(),
        ];
    }

    /**
     * Get members with filters
     */
    public function getMembers(int $perPage = 15, array $filters = [])
    {
        return $this->memberRepo->paginateWithFilters($perPage, $filters);
    }

    /**
     * Get active members
     */
    public function getActiveMembers()
    {
        return $this->memberRepo->getActive();
    }

    /**
     * Get members with pending penalties
     */
    public function getMembersWithPendingPenalties()
    {
        return $this->memberRepo->getMembersWithPendingPenalties();
    }

    /**
     * Check if member can borrow
     */
    public function canBorrow(int $memberId): bool
    {
        $member = $this->memberRepo->findOrFail($memberId);
        return $member->isActive() && !$member->hasUnpaidPenalties();
    }
}

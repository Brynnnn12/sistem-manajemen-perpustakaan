<?php

namespace App\Repositories;

use App\Models\Denda;

class DendaRepository extends BaseRepository
{
    /**
     * Constructor
     */
    public function __construct(Denda $model)
    {
        $this->model = $model;
    }

    /**
     * Get unpaid penalties
     */
    public function getUnpaid()
    {
        return $this->model->where('status', 'belum_lunas')->with(['member', 'peminjaman'])->get();
    }

    /**
     * Get paid penalties
     */
    public function getPaid()
    {
        return $this->model->where('status', 'lunas')->with(['member', 'peminjaman'])->get();
    }

    /**
     * Get member's penalties
     */
    public function getMemberPenalties(int $memberId)
    {
        return $this->model->where('member_id', $memberId)->with('peminjaman')->get();
    }

    /**
     * Get member's unpaid penalties
     */
    public function getMemberUnpaidPenalties(int $memberId)
    {
        return $this->model
            ->where('member_id', $memberId)
            ->where('status', 'belum_lunas')
            ->get();
    }

    /**
     * Get total unpaid for member
     */
    public function getMemberTotalUnpaid(int $memberId): float
    {
        return $this->model
            ->where('member_id', $memberId)
            ->where('status', 'belum_lunas')
            ->sum('jumlah');
    }

    /**
     * Get paginated penalties with filters
     */
    public function paginateWithFilters(int $perPage = 15, array $filters = [])
    {
        $query = $this->model;

        if (!empty($filters['status'])) {
            $query = $query->where('status', $filters['status']);
        }

        if (!empty($filters['member_id'])) {
            $query = $query->where('member_id', $filters['member_id']);
        }

        if (!empty($filters['search'])) {
            $keyword = $filters['search'];
            $query = $query->whereHas('member', function ($q) use ($keyword) {
                $q->whereHas('user', function ($user) use ($keyword) {
                    $user->where('name', 'like', "%{$keyword}%");
                });
            });
        }

        return $query->with(['member.user', 'peminjaman.buku'])->paginate($perPage);
    }

    /**
     * Get statistics
     */
    public function getStatistics()
    {
        return [
            'total_unpaid' => $this->model->where('status', 'belum_lunas')->sum('jumlah'),
            'total_paid' => $this->model->where('status', 'lunas')->sum('jumlah'),
            'unpaid_count' => $this->model->where('status', 'belum_lunas')->count(),
            'paid_count' => $this->model->where('status', 'lunas')->count(),
        ];
    }
}

<?php

namespace App\Repositories;

use App\Models\Peminjaman;

class PeminjamanRepository extends BaseRepository
{
    /**
     * Constructor
     */
    public function __construct(Peminjaman $model)
    {
        $this->model = $model;
    }

    /**
     * Get active loans
     */
    public function getActive()
    {
        return $this->model->where('status', 'dipinjam')->with(['member', 'buku'])->get();
    }

    /**
     * Get overdue loans
     */
    public function getOverdue()
    {
        return $this->model
            ->where('status', 'dipinjam')
            ->where('tanggal_kembali_rencana', '<', now()->toDateString())
            ->with(['member', 'buku'])
            ->get();
    }

    /**
     * Get member's active loans
     */
    public function getMemberActiveLoan(int $memberId)
    {
        return $this->model
            ->where('member_id', $memberId)
            ->where('status', 'dipinjam')
            ->with('buku')
            ->get();
    }

    /**
     * Get member's loan history
     */
    public function getMemberLoanHistory(int $memberId, int $perPage = 10)
    {
        return $this->model
            ->where('member_id', $memberId)
            ->with(['buku', 'denda'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get loans by status
     */
    public function getByStatus(string $status)
    {
        return $this->model->where('status', $status)->with(['member', 'buku'])->get();
    }

    /**
     * Get paginated loans with filters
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
            })->orWhereHas('buku', function ($q) use ($keyword) {
                $q->where('judul', 'like', "%{$keyword}%");
            });
        }

        return $query->with(['member.user', 'buku'])->paginate($perPage);
    }

    /**
     * Get statistics
     */
    public function getStatistics()
    {
        return [
            'active_loans' => $this->model->where('status', 'dipinjam')->count(),
            'overdue_loans' => $this->model
                ->where('status', 'dipinjam')
                ->where('tanggal_kembali_rencana', '<', now()->toDateString())
                ->count(),
            'returned_loans' => $this->model->where('status', 'dikembalikan')->count(),
            'total_loans' => $this->model->count(),
        ];
    }
}

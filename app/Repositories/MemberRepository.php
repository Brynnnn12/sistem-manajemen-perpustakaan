<?php

namespace App\Repositories;

use App\Models\Member;

class MemberRepository extends BaseRepository
{
    /**
     * Constructor
     */
    public function __construct(Member $model)
    {
        $this->model = $model;
    }

    /**
     * Get member by user id
     */
    public function findByUserId(int $userId): ?Member
    {
        return $this->model->where('user_id', $userId)->first();
    }

    /**
     * Get all active members
     */
    public function getActive()
    {
        return $this->model->where('status', 'aktif')->get();
    }

    /**
     * Get members with user data
     */
    public function getAllWithUser()
    {
        return $this->model->with('user')->get();
    }

    /**
     * Get paginated with filters
     */
    public function paginateWithFilters(int $perPage = 15, array $filters = [])
    {
        $query = $this->model;

        if (!empty($filters['status'])) {
            $query = $query->where('status', $filters['status']);
        }

        if (!empty($filters['search'])) {
            $keyword = $filters['search'];
            $query = $query->whereHas('user', function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%");
            })->orWhere('nomor_identitas', 'like', "%{$keyword}%");
        }

        return $query->with('user')->paginate($perPage);
    }

    /**
     * Get members with pending penalties
     */
    public function getMembersWithPendingPenalties()
    {
        return $this->model
            ->has('dendas', '>', 0)
            ->with(['dendas' => function ($q) {
                $q->where('status', 'belum_lunas');
            }])
            ->get();
    }
}

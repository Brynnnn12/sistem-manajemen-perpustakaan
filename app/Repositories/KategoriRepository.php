<?php

namespace App\Repositories;

use App\Models\Kategori;

class KategoriRepository extends BaseRepository
{
    /**
     * Constructor
     */
    public function __construct(Kategori $model)
    {
        $this->model = $model;
    }

    /**
     * Get kategori by slug
     */
    public function findBySlug(string $slug): ?Kategori
    {
        return $this->model->where('slug', $slug)->first();
    }

    /**
     * Get all kategoris with book count
     */
    public function getAllWithBookCount()
    {
        return $this->model->withCount('bukus')->get();
    }
}

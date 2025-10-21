<?php

namespace App\Repositories;

use App\Models\Buku;

class BukuRepository extends BaseRepository
{
    /**
     * Constructor
     */
    public function __construct(Buku $model)
    {
        $this->model = $model;
    }

    /**
     * Get all books with kategori
     */
    public function getAllWithKategori()
    {
        return $this->model->with('kategori')->get();
    }

    /**
     * Get available books
     */
    public function getAvailable()
    {
        return $this->model->where('stok_tersedia', '>', 0)->get();
    }

    /**
     * Get books by category
     */
    public function getByKategori(int $kategoriId)
    {
        return $this->model->where('kategori_id', $kategoriId)->get();
    }

    /**
     * Search books
     */
    public function search(string $keyword)
    {
        return $this->model
            ->where('judul', 'like', "%{$keyword}%")
            ->orWhere('pengarang', 'like', "%{$keyword}%")
            ->orWhere('penerbit', 'like', "%{$keyword}%")
            ->get();
    }

    /**
     * Get paginated with filters
     */
    public function paginateWithFilters(int $perPage = 15, array $filters = [])
    {
        $query = $this->model;

        if (!empty($filters['kategori_id'])) {
            $query = $query->where('kategori_id', $filters['kategori_id']);
        }

        if (!empty($filters['search'])) {
            $keyword = $filters['search'];
            $query = $query->where(function ($q) use ($keyword) {
                $q->where('judul', 'like', "%{$keyword}%")
                    ->orWhere('pengarang', 'like', "%{$keyword}%");
            });
        }

        return $query->with('kategori')->paginate($perPage);
    }

    /**
     * Get low stock books
     */
    public function getLowStock(int $threshold = 5)
    {
        return $this->model->where('stok_tersedia', '<', $threshold)->get();
    }
}

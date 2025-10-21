<?php

namespace App\Services;

use App\Repositories\BukuRepository;
use App\Models\Buku;

class BukuService
{
    /**
     * Constructor
     */
    public function __construct(private BukuRepository $bukuRepo) {}

    /**
     * Get catalog with filters
     */
    public function getCatalog(int $perPage = 15, array $filters = [])
    {
        return $this->bukuRepo->paginateWithFilters($perPage, $filters);
    }

    /**
     * Search books
     */
    public function searchBooks(string $keyword)
    {
        return $this->bukuRepo->search($keyword);
    }

    /**
     * Get available books
     */
    public function getAvailableBooks()
    {
        return $this->bukuRepo->getAvailable();
    }

    /**
     * Get books by category
     */
    public function getBooksByCategory(int $categoryId)
    {
        return $this->bukuRepo->getByKategori($categoryId);
    }

    /**
     * Check low stock
     */
    public function getLowStockBooks(int $threshold = 5)
    {
        return $this->bukuRepo->getLowStock($threshold);
    }

    /**
     * Create book with validation
     */
    public function createBook(array $data): Buku
    {
        $data['stok_tersedia'] = $data['stok'];
        return $this->bukuRepo->create($data);
    }

    /**
     * Update book stock
     */
    public function updateStock(int $bookId, int $newStock): Buku
    {
        $buku = $this->bukuRepo->findOrFail($bookId);
        $buku->update([
            'stok' => $newStock,
            'stok_tersedia' => min($buku->stok_tersedia, $newStock),
        ]);
        return $buku;
    }
}

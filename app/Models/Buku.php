<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'bukus';

    protected $fillable = [
        'judul',
        'pengarang',
        'penerbit',
        'tahun_terbit',
        'isbn',
        'kategori_id',
        'stok',
        'stok_tersedia',
        'deskripsi',
        'cover_image',
    ];

    protected $casts = [
        'tahun_terbit' => 'integer',
        'stok' => 'integer',
        'stok_tersedia' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relationship: Many books belong to one category
     */
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    /**
     * Relationship: One book has many loans
     */
    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class, 'buku_id');
    }

    /**
     * Check if book is available
     */
    public function isAvailable()
    {
        return $this->stok_tersedia > 0;
    }

    /**
     * Decrement available stock
     */
    public function decrementStock()
    {
        $this->decrement('stok_tersedia');
    }

    /**
     * Increment available stock
     */
    public function incrementStock()
    {
        $this->increment('stok_tersedia');
    }
}

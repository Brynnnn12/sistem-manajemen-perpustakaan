<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjamans';

    protected $fillable = [
        'member_id',
        'buku_id',
        'tanggal_pinjam',
        'tanggal_kembali_rencana',
        'tanggal_kembali_aktual',
        'status',
        'catatan',
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_kembali_rencana' => 'date',
        'tanggal_kembali_aktual' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relationship: Loan belongs to Member
     */
    public function member()
    {
        return $this->belongsTo(Member::class, 'member_id');
    }

    /**
     * Relationship: Loan belongs to Book
     */
    public function buku()
    {
        return $this->belongsTo(Buku::class, 'buku_id');
    }

    /**
     * Relationship: One loan has one penalty
     */
    public function denda()
    {
        return $this->hasOne(Denda::class, 'peminjaman_id');
    }

    /**
     * Check if loan is overdue
     */
    public function isOverdue()
    {
        if ($this->status !== 'dipinjam') {
            return false;
        }
        return Carbon::now()->gt($this->tanggal_kembali_rencana);
    }

    /**
     * Get days overdue
     */
    public function getDaysOverdue()
    {
        if (!$this->isOverdue()) {
            return 0;
        }
        return Carbon::now()->diffInDays($this->tanggal_kembali_rencana);
    }

    /**
     * Calculate penalty amount
     */
    public function calculatePenaltyAmount($dailyRate = 5000)
    {
        if ($this->status !== 'dipinjam') {
            return 0;
        }

        $daysOverdue = $this->getDaysOverdue();
        return $daysOverdue > 0 ? $daysOverdue * $dailyRate : 0;
    }

    /**
     * Mark as returned
     */
    public function markAsReturned()
    {
        $this->status = 'dikembalikan';
        $this->tanggal_kembali_aktual = Carbon::now()->toDateString();
        $this->save();
    }

    /**
     * Get remaining loan days
     */
    public function getRemainingDays()
    {
        if ($this->status !== 'dipinjam') {
            return 0;
        }
        return $this->tanggal_kembali_rencana->diffInDays(Carbon::now());
    }
}

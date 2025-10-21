<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $table = 'members';

    protected $fillable = [
        'user_id',
        'nomor_identitas',
        'alamat',
        'telepon',
        'tanggal_daftar',
        'status',
    ];

    protected $casts = [
        'tanggal_daftar' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relationship: Member belongs to User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relationship: One member has many loans
     */
    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class, 'member_id');
    }

    /**
     * Relationship: One member has many penalties
     */
    public function dendas()
    {
        return $this->hasMany(Denda::class, 'member_id');
    }

    /**
     * Check if member is active
     */
    public function isActive()
    {
        return $this->status === 'aktif';
    }

    /**
     * Get active loans
     */
    public function activeLoanCount()
    {
        return $this->peminjamans()
            ->where('status', 'dipinjam')
            ->count();
    }

    /**
     * Get unpaid penalties
     */
    public function unpaidPenalties()
    {
        return $this->dendas()
            ->where('status', 'belum_lunas')
            ->sum('jumlah');
    }

    /**
     * Check if member has unpaid penalties
     */
    public function hasUnpaidPenalties()
    {
        return $this->unpaidPenalties() > 0;
    }
}

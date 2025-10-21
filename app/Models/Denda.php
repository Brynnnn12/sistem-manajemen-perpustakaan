<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Denda extends Model
{
    use HasFactory;

    protected $table = 'dendas';

    protected $fillable = [
        'member_id',
        'peminjaman_id',
        'jumlah',
        'status',
        'tanggal_pembayaran',
        'bukti_pembayaran',
        'catatan',
    ];

    protected $casts = [
        'jumlah' => 'decimal:2',
        'tanggal_pembayaran' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relationship: Penalty belongs to Member
     */
    public function member()
    {
        return $this->belongsTo(Member::class, 'member_id');
    }

    /**
     * Relationship: Penalty belongs to Loan
     */
    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'peminjaman_id');
    }

    /**
     * Check if penalty is paid
     */
    public function isPaid()
    {
        return $this->status === 'lunas';
    }

    /**
     * Mark as paid
     */
    public function markAsPaid()
    {
        $this->status = 'lunas';
        $this->tanggal_pembayaran = now();
        $this->save();
    }
}

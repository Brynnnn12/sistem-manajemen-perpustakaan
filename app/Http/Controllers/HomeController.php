<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\Member;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Display home page with recent books
     */
    public function index()
    {
        $recentBooks = Buku::with('kategori')
            ->where('stok', '>', 0)
            ->latest()
            ->take(8)
            ->get();

        return view('home.index', compact('recentBooks'));
    }

    /**
     * Display all books with search and filter
     */
    public function books(Request $request)
    {
        $query = Buku::with('kategori');

        // Search by title or author
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('penulis', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->has('kategori') && !empty($request->kategori)) {
            $query->where('kategori_id', $request->kategori);
        }

        // Sort
        $sort = $request->get('sort', 'terbaru');
        switch ($sort) {
            case 'populer':
                $query->orderByDesc('stok'); // Most popular by stock
                break;
            case 'stok':
                $query->orderByDesc('stok_tersedia');
                break;
            case 'terbaru':
            default:
                $query->latest();
                break;
        }

        $books = $query->paginate(12);
        $totalBooks = Buku::count();

        // Get all categories with book count
        $kategoris = Kategori::withCount('bukus')->get();

        return view('home.books', compact('books', 'totalBooks', 'kategoris'));
    }

    /**
     * Borrow book directly from home page (for authenticated users only)
     */
    public function borrowBook(Request $request, $bukuId)
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu untuk meminjam buku'
            ], 401);
        }

        // Find the book
        $buku = Buku::findOrFail($bukuId);

        // Check if book is available
        if ($buku->stok_tersedia <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Buku tidak tersedia'
            ], 400);
        }

        // Find or create member for user
        $member = Member::where('user_id', Auth::id())->first();
        if (!$member) {
            return response()->json([
                'success' => false,
                'message' => 'Data member tidak ditemukan. Silakan hubungi admin.'
            ], 400);
        }

        // Check if member has reached borrowing limit
        $activeBorrows = Peminjaman::where('member_id', $member->id)
            ->where('status', 'dipinjam')
            ->count();

        if ($activeBorrows >= 5) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah mencapai batas maksimal peminjaman (5 buku)'
            ], 400);
        }

        try {
            // Create borrowing record
            $peminjaman = Peminjaman::create([
                'member_id' => $member->id,
                'buku_id' => $buku->id,
                'tanggal_pinjam' => now()->format('Y-m-d'),
                'tanggal_kembali_rencana' => now()->addDays(7)->format('Y-m-d'),
                'status' => 'dipinjam',
                'catatan' => 'Dipinjam dari home page'
            ]);

            // Update book stock
            $buku->decrement('stok_tersedia');

            return response()->json([
                'success' => true,
                'message' => 'Buku berhasil dipinjam! Silakan kembalikan dalam 7 hari.',
                'borrowId' => $peminjaman->id
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memproses peminjaman: ' . $e->getMessage()
            ], 500);
        }
    }
}

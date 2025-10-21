<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PeminjamanService;
use App\Services\DendaService;
use App\Repositories\PeminjamanRepository;
use App\Repositories\BukuRepository;

class DashboardController extends Controller
{
    /**
     * Constructor
     */
    public function __construct(
        private PeminjamanService $peminjamanService,
        private DendaService $dendaService,
        private PeminjamanRepository $peminjamanRepo,
        private BukuRepository $bukuRepo,
    ) {}

    /**
     * Display the dashboard overview.
     */
    public function index()
    {
        // Ambil statistik real dari database
        $statistics = [
            'total_books' => \App\Models\Buku::count(),
            'available_books' => \App\Models\Buku::sum('stok_tersedia'),
            'total_members' => \App\Models\Member::count(),
            'active_members' => \App\Models\Member::where('status', 'aktif')->count(),
            'active_loans' => \App\Models\Peminjaman::whereNull('tanggal_kembali_aktual')->where('status', 'dipinjam')->count(),
            'overdue_loans' => \App\Models\Peminjaman::whereNull('tanggal_kembali_aktual')->where('status', 'dipinjam')->whereDate('tanggal_kembali_rencana', '<', now())->count(),
            'total_penalties' => \App\Models\Denda::whereNull('tanggal_pembayaran')->sum('jumlah'),
            'unpaid_penalties' => \App\Models\Denda::whereNull('tanggal_pembayaran')->count(),
            'unpaid_penalties_count' => \App\Models\Denda::whereNull('tanggal_pembayaran')->count(),
            'low_stock_books' => \App\Models\Buku::where('stok_tersedia', '<=', 3)
                ->select('judul', 'stok_tersedia')
                ->get()
                ->toArray(),
            'recent_loans' => \App\Models\Peminjaman::with(['member', 'buku'])
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get()
                ->map(function ($loan) {
                    return [
                        'member_name' => $loan->member->nama,
                        'buku_title' => $loan->buku->judul,
                        'tanggal_pinjam' => $loan->tanggal_pinjam,
                        'status' => $loan->status,
                        'created_at' => $loan->created_at->format('d M Y H:i'),
                    ];
                }),
        ];

        // Data untuk chart peminjaman per bulan (6 bulan terakhir)
        $loanChartData = $this->getLoanChartData();

        // Data untuk chart status buku
        $bookStatusChartData = $this->getBookStatusChartData();

        // Data untuk chart denda per bulan
        $penaltyChartData = $this->getPenaltyChartData();

        return view('dashboard.main.index', compact('statistics', 'loanChartData', 'bookStatusChartData', 'penaltyChartData'));
    }

    /**
     * Get loan chart data for last 6 months
     */
    private function getLoanChartData()
    {
        $months = [];
        $loanCounts = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $months[] = $date->format('M Y');

            $count = \App\Models\Peminjaman::whereYear('tanggal_pinjam', $date->year)
                ->whereMonth('tanggal_pinjam', $date->month)
                ->count();

            $loanCounts[] = $count;
        }

        return [
            'labels' => $months,
            'datasets' => [[
                'label' => 'Jumlah Peminjaman',
                'data' => $loanCounts,
                'backgroundColor' => [
                    'rgba(59, 130, 246, 0.8)',
                    'rgba(16, 185, 129, 0.8)',
                    'rgba(245, 158, 11, 0.8)',
                    'rgba(239, 68, 68, 0.8)',
                    'rgba(139, 92, 246, 0.8)',
                    'rgba(236, 72, 153, 0.8)'
                ],
                'borderColor' => [
                    'rgba(59, 130, 246, 1)',
                    'rgba(16, 185, 129, 1)',
                    'rgba(245, 158, 11, 1)',
                    'rgba(239, 68, 68, 1)',
                    'rgba(139, 92, 246, 1)',
                    'rgba(236, 72, 153, 1)'
                ],
                'borderWidth' => 1,
                'borderRadius' => 4,
                'borderSkipped' => false
            ]]
        ];
    }

    /**
     * Get book status chart data
     */
    private function getBookStatusChartData()
    {
        $totalBooks = \App\Models\Buku::count();
        $availableBooks = \App\Models\Buku::where('stok_tersedia', '>', 0)->count();
        $outOfStockBooks = $totalBooks - $availableBooks;

        return [
            'labels' => ['Tersedia', 'Habis'],
            'datasets' => [[
                'data' => [$availableBooks, $outOfStockBooks],
                'backgroundColor' => ['#10B981', '#EF4444'],
                'borderWidth' => 2,
                'borderColor' => '#ffffff'
            ]]
        ];
    }

    /**
     * Get penalty chart data for last 6 months
     */
    private function getPenaltyChartData()
    {
        $months = [];
        $penaltyAmounts = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $months[] = $date->format('M Y');

            $amount = \App\Models\Denda::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('jumlah');

            $penaltyAmounts[] = $amount;
        }

        return [
            'labels' => $months,
            'datasets' => [[
                'label' => 'Total Denda',
                'data' => $penaltyAmounts,
                'borderColor' => 'rgba(239, 68, 68, 1)',
                'backgroundColor' => 'rgba(239, 68, 68, 0.1)',
                'borderWidth' => 3,
                'fill' => true,
                'tension' => 0.4,
                'pointBackgroundColor' => 'rgba(239, 68, 68, 1)',
                'pointBorderColor' => '#ffffff',
                'pointBorderWidth' => 2,
                'pointRadius' => 6,
                'pointHoverRadius' => 8
            ]]
        ];
    }

    /**
     * Display user's borrowing history (view-only for members)
     */
    public function myBorrowings(Request $request)
    {
        // Get current user's member record
        $member = \App\Models\Member::where('user_id', \Illuminate\Support\Facades\Auth::id())->firstOrFail();

        // Get borrowing history
        $borrowings = \App\Models\Peminjaman::with(['buku', 'member'])
            ->where('member_id', $member->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Calculate statistics
        $activeBorrows = \App\Models\Peminjaman::where('member_id', $member->id)
            ->where('status', 'dipinjam')
            ->count();

        $overdueBorrows = \App\Models\Peminjaman::where('member_id', $member->id)
            ->where('status', 'dipinjam')
            ->whereDate('tanggal_kembali_rencana', '<', now())
            ->count();

        $totalPenalties = \App\Models\Denda::where('member_id', $member->id)
            ->whereNull('tanggal_pembayaran')
            ->sum('jumlah');

        return view('dashboard.my-borrowings', compact('borrowings', 'activeBorrows', 'overdueBorrows', 'totalPenalties'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;
use App\Services\PeminjamanService;
use App\Repositories\PeminjamanRepository;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class PeminjamanController extends Controller
{
    use AuthorizesRequests;

    /**
     * Constructor
     */
    public function __construct(
        private PeminjamanRepository $peminjamanRepo,
        private PeminjamanService $peminjamanService,
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filters = [
            'status' => $request->get('status'),
            'member_id' => $request->get('member_id'),
            'search' => $request->get('search'),
        ];

        $peminjamans = $this->peminjamanRepo->paginateWithFilters(15, $filters);

        return view('dashboard.peminjaman.index', compact('peminjamans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Peminjaman::class);

        return view('dashboard.peminjaman.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Peminjaman::class);

        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'buku_id' => 'required|exists:bukus,id',
            'duration_days' => 'nullable|integer|min:1|max:90',
        ]);

        try {
            $durationDays = $validated['duration_days'] ?? 14;
            $this->peminjamanService->createLoan(
                $validated['member_id'],
                $validated['buku_id'],
                $durationDays
            );

            return redirect()->route('peminjamans.index')
                ->with('success', 'Peminjaman berhasil dibuat');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Peminjaman $peminjaman)
    {
        $this->authorize('view', $peminjaman);
        $peminjaman->load(['member.user', 'buku.kategori', 'denda']);

        return view('dashboard.peminjaman.show', compact('peminjaman'));
    }

    /**
     * Return loan
     */
    public function return(Peminjaman $peminjaman)
    {
        $this->authorize('update', $peminjaman);

        try {
            $this->peminjamanService->returnLoan($peminjaman->id);

            return redirect()->route('peminjamans.show', $peminjaman)
                ->with('success', 'Peminjaman berhasil dikembalikan');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}

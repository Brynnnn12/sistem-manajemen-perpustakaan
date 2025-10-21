<?php

namespace App\Http\Controllers;

use App\Models\Denda;
use Illuminate\Http\Request;
use App\Services\DendaService;
use App\Repositories\DendaRepository;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class DendaController extends Controller
{
    use AuthorizesRequests;

    /**
     * Constructor
     */
    public function __construct(
        private DendaRepository $dendaRepo,
        private DendaService $dendaService,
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

        $dendas = $this->dendaRepo->paginateWithFilters(15, $filters);

        return view('denda.index', compact('dendas'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Denda $denda)
    {
        $this->authorize('view', $denda);
        $denda->load(['member.user', 'peminjaman.buku']);

        return view('denda.show', compact('denda'));
    }

    /**
     * Mark denda as paid
     */
    public function markAsPaid(Request $request, Denda $denda)
    {
        $this->authorize('update', $denda);

        $validated = $request->validate([
            'bukti_pembayaran' => 'nullable|string',
        ]);

        try {
            $this->dendaService->markAsPaid(
                $denda->id,
                $validated['bukti_pembayaran'] ?? null
            );

            return redirect()->route('dendas.show', $denda)
                ->with('success', 'Denda berhasil dibayar');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Get member's outstanding penalties
     */
    public function memberOutstanding(int $memberId)
    {
        return response()->json(
            $this->dendaService->getMemberOutstandingPenalties($memberId)
        );
    }

    /**
     * Get statistics
     */
    public function statistics()
    {
        $this->authorize('viewAny', Denda::class);
        $stats = $this->dendaService->getStatistics();

        return view('denda.statistics', compact('stats'));
    }
}

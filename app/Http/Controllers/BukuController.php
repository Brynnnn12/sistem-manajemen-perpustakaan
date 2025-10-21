<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use App\Repositories\BukuRepository;
use App\Services\BukuService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class BukuController extends Controller
{

    use AuthorizesRequests;
    public function __construct(
        private BukuRepository $bukuRepo,
        private BukuService $bukuService,
    ) {
        // constructor left intentionally empty; dependencies are property-promoted
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filters = [
            'kategori_id' => $request->get('kategori_id'),
            'search' => $request->get('search'),
        ];

        $bukus = $this->bukuService->getCatalog(15, $filters);
        $kategoris = Kategori::all();

        return view('dashboard.buku.index', compact('bukus', 'kategoris'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Buku::class);
        $kategoris = Kategori::all();

        return view('dashboard.buku.create', compact('kategoris'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Buku::class);

        $validated = $request->validate([
            'judul' => 'required|string',
            'pengarang' => 'required|string',
            'penerbit' => 'nullable|string',
            'tahun_terbit' => 'nullable|integer|min:1900|max:' . date('Y'),
            'isbn' => 'required|unique:bukus',
            'kategori_id' => 'required|exists:kategoris,id',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            $path = $request->file('cover_image')->store('covers', 'public');
            $validated['cover_image'] = $path;
        }

        $this->bukuService->createBook($validated);

        return redirect()->route('bukus.index')
            ->with('success', 'Buku berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Buku $buku)
    {
        $buku->load('kategori');
        return view('dashboard.buku.show', compact('buku'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Buku $buku)
    {
        $this->authorize('update', $buku);
        $kategoris = Kategori::all();

        return view('dashboard.buku.edit', compact('buku', 'kategoris'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Buku $buku)
    {
        $this->authorize('update', $buku);

        $validated = $request->validate([
            'judul' => 'required|string',
            'pengarang' => 'required|string',
            'penerbit' => 'nullable|string',
            'tahun_terbit' => 'nullable|integer|min:1900|max:' . date('Y'),
            'isbn' => 'required|unique:bukus,isbn,' . $buku->id,
            'kategori_id' => 'required|exists:kategoris,id',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            // Delete old image if exists
            if ($buku->cover_image && Storage::disk('public')->exists($buku->cover_image)) {
                Storage::disk('public')->delete($buku->cover_image);
            }

            $path = $request->file('cover_image')->store('covers', 'public');
            $validated['cover_image'] = $path;
        }

        $this->bukuRepo->update($buku->id, $validated);

        return redirect()->route('bukus.index')
            ->with('success', 'Buku berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Buku $buku)
    {
        $this->authorize('delete', $buku);
        $this->bukuRepo->delete($buku->id);

        return redirect()->route('bukus.index')
            ->with('success', 'Buku berhasil dihapus');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Repositories\KategoriRepository;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class KategoriController extends Controller
{
    use AuthorizesRequests;

    /**
     * Constructor
     */
    public function __construct(private KategoriRepository $kategoriRepo) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kategoris = $this->kategoriRepo->paginate(15);
        return view('dashboard.kategori.index', compact('kategoris'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.kategori.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|unique:kategoris',
            'deskripsi' => 'nullable|string',
        ]);

        $validated['slug'] = Str::slug($validated['nama']);

        $this->authorize('create', Kategori::class);
        $this->kategoriRepo->create($validated);

        return redirect()->route('kategoris.index')
            ->with('success', 'Kategori berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Kategori $kategori)
    {
        return view('dashboard.kategori.show', compact('kategori'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kategori $kategori)
    {
        $this->authorize('update', $kategori);
        return view('dashboard.kategori.edit', compact('kategori'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kategori $kategori)
    {
        $this->authorize('update', $kategori);

        $validated = $request->validate([
            'nama' => 'required|string|unique:kategoris,nama,' . $kategori->id,
            'deskripsi' => 'nullable|string',
        ]);

        $validated['slug'] = Str::slug($validated['nama']);
        $this->kategoriRepo->update($kategori->id, $validated);

        return redirect()->route('kategoris.index')
            ->with('success', 'Kategori berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kategori $kategori)
    {
        $this->authorize('delete', $kategori);
        $this->kategoriRepo->delete($kategori->id);

        return redirect()->route('kategoris.index')
            ->with('success', 'Kategori berhasil dihapus');
    }
}

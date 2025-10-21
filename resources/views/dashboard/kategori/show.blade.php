<!-- Kategori Show View -->
<x-layout.dashboard title="{{ $kategori->nama }}">
    <div class="grid grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="col-span-2">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">{{ $kategori->nama }}</h1>
                        <p class="text-gray-600 text-sm mt-1">Slug: <code
                                class="bg-gray-100 px-2 py-1 rounded">{{ $kategori->slug }}</code></p>
                    </div>
                    @can('update', $kategori)
                        <a href="{{ route('kategoris.edit', $kategori) }}" class="btn btn-warning">
                            <i class="fas fa-edit mr-2"></i>Edit
                        </a>
                    @endcan
                </div>

                <!-- Deskripsi -->
                <div class="mt-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-2">Deskripsi</h2>
                    <p class="text-gray-700 leading-relaxed">
                        {{ $kategori->deskripsi ?? 'Tidak ada deskripsi' }}
                    </p>
                </div>

                <!-- Info -->
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">Dibuat pada</p>
                            <p class="font-medium text-gray-900">{{ $kategori->created_at->format('d M Y H:i') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Diupdate</p>
                            <p class="font-medium text-gray-900">{{ $kategori->updated_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Statistik -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Statistik</h3>
                <div class="text-center">
                    <div class="text-4xl font-bold text-blue-600">{{ $kategori->bukus()->count() }}</div>
                    <p class="text-gray-600 text-sm mt-2">Total Buku</p>
                </div>
            </div>

            <!-- Actions -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Aksi</h3>
                <div class="space-y-2">
                    <a href="{{ route('kategoris.index') }}" class="block btn btn-secondary text-center">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali
                    </a>
                    @can('delete', $kategori)
                        <form action="{{ route('kategoris.destroy', $kategori) }}" method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full btn btn-danger">
                                <i class="fas fa-trash mr-2"></i>Hapus
                            </button>
                        </form>
                    @endcan
                </div>
            </div>
        </div>
    </div>

    <!-- Related Books -->
    <div class="mt-6">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Buku dalam Kategori Ini</h2>
            @if ($kategori->bukus()->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($kategori->bukus as $buku)
                        <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                            <h3 class="font-semibold text-gray-900">{{ $buku->judul }}</h3>
                            <p class="text-sm text-gray-600">{{ $buku->pengarang }}</p>
                            <p class="text-xs text-gray-500 mt-2">Stok: {{ $buku->stok_tersedia }}/{{ $buku->stok }}
                            </p>
                            <a href="{{ route('bukus.show', $buku) }}"
                                class="text-blue-600 hover:text-blue-900 text-sm mt-2 inline-block">
                                Lihat Detail →
                            </a>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-600 text-center py-4">Belum ada buku dalam kategori ini</p>
            @endif
        </div>
    </div>
</x-layout.dashboard>

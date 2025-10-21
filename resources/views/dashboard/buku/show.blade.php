<!-- Buku Show View -->
<x-layout.dashboard title="{{ $buku->judul }}">
    <div class="grid grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="col-span-2">
            <div class="bg-white rounded-lg shadow-md p-6 space-y-6">
                <!-- Header -->
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ $buku->judul }}</h1>
                    <p class="text-gray-600">Oleh <span class="font-semibold">{{ $buku->pengarang }}</span></p>
                </div>

                <!-- Book Info -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 pt-4 border-t border-gray-200">
                    <div>
                        <p class="text-sm text-gray-600">Penerbit</p>
                        <p class="font-semibold text-gray-900">{{ $buku->penerbit ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Tahun Terbit</p>
                        <p class="font-semibold text-gray-900">{{ $buku->tahun_terbit ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Kategori</p>
                        <p class="font-semibold text-gray-900">{{ $buku->kategori->nama }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">ISBN</p>
                        <code class="font-semibold bg-gray-100 px-2 py-1 rounded text-sm">{{ $buku->isbn }}</code>
                    </div>
                </div>

                <!-- Deskripsi -->
                <div class="pt-4 border-t border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900 mb-2">Deskripsi</h2>
                    <p class="text-gray-700 leading-relaxed">
                        {{ $buku->deskripsi ?? 'Tidak ada deskripsi' }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Cover Image -->
            @if ($buku->cover_image)
                <div class="bg-white rounded-lg shadow-md p-6">
                    <img src="{{ asset('storage/' . $buku->cover_image) }}" alt="{{ $buku->judul }}"
                        class="w-full h-auto rounded-lg shadow-md">
                </div>
            @endif

            <!-- Stock Info -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Stok</h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Total Stok</span>
                        <span class="text-2xl font-bold text-blue-600">{{ $buku->stok }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Tersedia</span>
                        <span
                            class="text-2xl font-bold {{ $buku->stok_tersedia > 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $buku->stok_tersedia }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center pt-2 border-t border-gray-200">
                        <span class="text-gray-600">Dipinjam</span>
                        <span
                            class="text-2xl font-bold text-orange-600">{{ $buku->stok - $buku->stok_tersedia }}</span>
                    </div>
                </div>

                <!-- Status Badge -->
                <div class="mt-4">
                    @if ($buku->stok_tersedia > 0)
                        <span class="px-4 py-2 bg-green-100 text-green-800 rounded-full text-sm font-semibold">
                            ✓ Tersedia
                        </span>
                    @else
                        <span class="px-4 py-2 bg-red-100 text-red-800 rounded-full text-sm font-semibold">
                            ✗ Tidak Tersedia
                        </span>
                    @endif
                </div>
            </div>

            <!-- Actions -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Aksi</h3>
                <div class="space-y-2">
                    @can('update', $buku)
                        <a href="{{ route('bukus.edit', $buku) }}" class="block btn btn-warning text-center">
                            <i class="fas fa-edit mr-2"></i>Edit
                        </a>
                    @endcan
                    <a href="{{ route('bukus.index') }}" class="block btn btn-secondary text-center">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali
                    </a>
                    @can('delete', $buku)
                        <form action="{{ route('bukus.destroy', $buku) }}" method="POST"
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

            <!-- Metadata -->
            <div class="bg-gray-50 rounded-lg p-4 text-xs text-gray-600">
                <div class="space-y-2">
                    <p><span class="font-semibold">Dibuat:</span> {{ $buku->created_at->format('d M Y H:i') }}</p>
                    <p><span class="font-semibold">Diupdate:</span> {{ $buku->updated_at->format('d M Y H:i') }}</p>
                </div>
            </div>
        </div>
    </div>
</x-layout.dashboard>

<!-- Buku Index View -->
<x-layout.dashboard title="Katalog Buku">
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">📖 Katalog Buku</h1>
                <p class="text-gray-600 mt-1">Daftar semua buku di perpustakaan</p>
            </div>
            @can('create', App\Models\Buku::class)
                <a href="{{ route('bukus.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus mr-2"></i>Tambah Buku
                </a>
            @endcan
        </div>

        <!-- Search & Filter -->
        <div class="bg-white rounded-lg shadow-md p-4">
            <form method="GET" action="{{ route('bukus.index') }}" class="flex gap-4">
                <div class="flex-1">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari judul, pengarang..."
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" />
                </div>
                <select name="kategori_id"
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoris as $k)
                        <option value="{{ $k->id }}" {{ request('kategori_id') == $k->id ? 'selected' : '' }}>
                            {{ $k->nama }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search mr-2"></i>Cari
                </button>
            </form>
        </div>

        <!-- Table Card -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            @if ($bukus->count() > 0)
                <x-ui.table :headers="['Cover', 'Judul', 'Pengarang', 'Kategori', 'ISBN', 'Stok', 'Aksi']">
                    @forelse($bukus as $buku)
                        <tr>
                            <td class="px-6 py-4">
                                @if ($buku->cover_image)
                                    <img src="{{ asset('storage/' . $buku->cover_image) }}" alt="{{ $buku->judul }}"
                                        class="w-10 h-14 object-cover rounded">
                                @else
                                    <div class="w-10 h-14 bg-gray-200 rounded flex items-center justify-center">
                                        <i class="fas fa-book text-gray-400"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="text-sm font-medium text-gray-900">{{ Str::limit($buku->judul, 30) }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-gray-600">{{ $buku->pengarang }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span
                                    class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    {{ $buku->kategori->nama }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <code class="text-sm bg-gray-100 px-2 py-1 rounded">{{ $buku->isbn }}</code>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm">
                                    <span
                                        class="font-semibold {{ $buku->stok_tersedia > 0 ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $buku->stok_tersedia }}
                                    </span>
                                    / {{ $buku->stok }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right text-sm font-medium">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('bukus.show', $buku) }}"
                                        class="text-blue-600 hover:text-blue-900">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @can('update', $buku)
                                        <a href="{{ route('bukus.edit', $buku) }}"
                                            class="text-yellow-600 hover:text-yellow-900">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    @endcan
                                    @can('delete', $buku)
                                        <form action="{{ route('bukus.destroy', $buku) }}" method="POST" class="inline"
                                            onsubmit="return confirm('Yakin ingin menghapus?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                                <i class="fas fa-inbox text-3xl mb-2"></i>
                                <p>Tidak ada buku</p>
                            </td>
                        </tr>
                    @endforelse
                </x-ui.table>

                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $bukus->links() }}
                </div>
            @else
                <div class="px-6 py-12 text-center">
                    <i class="fas fa-book-open text-4xl text-gray-300 mb-4"></i>
                    <p class="text-gray-600 text-lg">Belum ada buku</p>
                </div>
            @endif
        </div>
    </div>
</x-layout.dashboard>

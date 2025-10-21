<!-- Kategori Index View -->
<x-layout.dashboard title="Daftar Kategori">
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">📚 Kategori Buku</h1>
                <p class="text-gray-600 mt-1">Kelola kategori buku perpustakaan</p>
            </div>
            @can('create', App\Models\Kategori::class)
                <a href="{{ route('kategoris.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus mr-2"></i>Tambah Kategori
                </a>
            @endcan
        </div>

        <!-- Table Card -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            @if ($kategoris->count() > 0)
                <x-ui.table :headers="['Nama', 'Deskripsi', 'Slug', 'Aksi']">
                    @forelse($kategoris as $kategori)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm font-medium text-gray-900">{{ $kategori->nama }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-gray-600">{{ Str::limit($kategori->deskripsi, 50) }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span
                                    class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                    {{ $kategori->slug }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right text-sm font-medium">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('kategoris.show', $kategori) }}"
                                        class="text-blue-600 hover:text-blue-900">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @can('update', $kategori)
                                        <a href="{{ route('kategoris.edit', $kategori) }}"
                                            class="text-yellow-600 hover:text-yellow-900">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    @endcan
                                    @can('delete', $kategori)
                                        <form action="{{ route('kategoris.destroy', $kategori) }}" method="POST"
                                            class="inline" onsubmit="return confirm('Yakin ingin menghapus?');">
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
                            <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                                <i class="fas fa-inbox text-3xl mb-2"></i>
                                <p>Belum ada kategori</p>
                            </td>
                        </tr>
                    @endforelse
                </x-ui.table>

                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $kategoris->links() }}
                </div>
            @else
                <div class="px-6 py-12 text-center">
                    <i class="fas fa-folder-open text-4xl text-gray-300 mb-4"></i>
                    <p class="text-gray-600 text-lg">Belum ada kategori</p>
                </div>
            @endif
        </div>
    </div>
</x-layout.dashboard>

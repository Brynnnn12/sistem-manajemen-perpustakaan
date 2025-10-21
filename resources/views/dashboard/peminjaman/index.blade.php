<!-- Peminjaman Index View -->
<x-layout.dashboard title="Daftar Peminjaman">
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">📖 Daftar Peminjaman</h1>
                <p class="text-gray-600 mt-1">Kelola transaksi peminjaman buku</p>
            </div>
            @can('create', App\Models\Peminjaman::class)
                <a href="{{ route('peminjamans.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus mr-2"></i>Tambah Peminjaman
                </a>
            @endcan
        </div>

        <!-- Search & Filter -->
        <div class="bg-white rounded-lg shadow-md p-4">
            <form action="{{ route('peminjamans.index') }}" method="GET" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <input type="text" name="search" placeholder="Cari member atau buku..."
                            value="{{ request('search') }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" />
                    </div>
                    <div>
                        <select name="status"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Semua Status</option>
                            <option value="dipinjam" {{ request('status') === 'dipinjam' ? 'selected' : '' }}>Dipinjam
                            </option>
                            <option value="dikembalikan" {{ request('status') === 'dikembalikan' ? 'selected' : '' }}>
                                Dikembalikan</option>
                            <option value="hilang" {{ request('status') === 'hilang' ? 'selected' : '' }}>Hilang
                            </option>
                        </select>
                    </div>
                    <div class="col-span-2 flex gap-2">
                        <button type="submit" class="btn btn-primary flex-1">
                            <i class="fas fa-search mr-2"></i>Cari
                        </button>
                        <a href="{{ route('peminjamans.index') }}" class="btn btn-secondary flex-1">
                            <i class="fas fa-redo mr-2"></i>Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Table Card -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            @if ($peminjamans->count() > 0)
                <x-ui.table :headers="['Member', 'Buku', 'Tanggal Pinjam', 'Kembali Rencana', 'Status', 'Aksi']">
                    @forelse($peminjamans as $pinjam)
                        <tr>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                {{ $pinjam->member->user->name ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $pinjam->buku->judul ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $pinjam->tanggal_pinjam->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <span
                                    class="{{ $pinjam->isOverdue() && $pinjam->status === 'dipinjam' ? 'text-red-600 font-bold' : 'text-gray-600' }}">
                                    {{ $pinjam->tanggal_kembali_rencana->format('d M Y') }}
                                    @if ($pinjam->isOverdue() && $pinjam->status === 'dipinjam')
                                        <span class="text-red-600 text-xs">({{ $pinjam->getDaysOverdue() }}
                                            hari)</span>
                                    @endif
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-3 py-1 inline-flex text-xs font-semibold rounded-full
                                    {{ $pinjam->status === 'dipinjam' ? 'bg-blue-100 text-blue-800' : ($pinjam->status === 'dikembalikan' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800') }}">
                                    {{ ucfirst(str_replace('_', ' ', $pinjam->status)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right text-sm">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('peminjamans.show', $pinjam) }}"
                                        class="text-blue-600 hover:text-blue-900">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                Belum ada peminjaman
                            </td>
                        </tr>
                    @endforelse
                </x-ui.table>

                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $peminjamans->links() }}
                </div>
            @else
                <div class="px-6 py-12 text-center">
                    <i class="fas fa-book text-4xl text-gray-300 mb-4"></i>
                    <p class="text-gray-600 text-lg">Belum ada peminjaman</p>
                </div>
            @endif
        </div>
    </div>
</x-layout.dashboard>

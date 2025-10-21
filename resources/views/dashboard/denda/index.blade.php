<!-- Denda Index View -->
<x.layout.dashboard title="Daftar Denda">
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">💰 Daftar Denda</h1>
                <p class="text-gray-600 mt-1">Kelola keterlambatan pengembalian buku</p>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-3 gap-4">
            <div class="bg-white rounded-lg shadow-md p-6">
                <p class="text-sm text-gray-600">Total Denda</p>
                <p class="text-3xl font-bold text-gray-900">Rp {{ number_format($totalDenda, 0, ',', '.') }}</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-6">
                <p class="text-sm text-gray-600">Belum Lunas</p>
                <p class="text-3xl font-bold text-red-600">Rp {{ number_format($totalBelumLunas, 0, ',', '.') }}</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-6">
                <p class="text-sm text-gray-600">Sudah Lunas</p>
                <p class="text-3xl font-bold text-green-600">Rp {{ number_format($totalLunas, 0, ',', '.') }}</p>
            </div>
        </div>

        <!-- Search & Filter -->
        <div class="bg-white rounded-lg shadow-md p-4">
            <form action="{{ route('dendas.index') }}" method="GET" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <input type="text" name="search" placeholder="Cari member..."
                            value="{{ request('search') }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" />
                    </div>
                    <div>
                        <select name="status"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Semua Status</option>
                            <option value="belum_lunas" {{ request('status') === 'belum_lunas' ? 'selected' : '' }}>
                                Belum Lunas</option>
                            <option value="lunas" {{ request('status') === 'lunas' ? 'selected' : '' }}>Lunas</option>
                        </select>
                    </div>
                    <div class="col-span-2 flex gap-2">
                        <button type="submit" class="btn btn-primary flex-1">
                            <i class="fas fa-search mr-2"></i>Cari
                        </button>
                        <a href="{{ route('dendas.index') }}" class="btn btn-secondary flex-1">
                            <i class="fas fa-redo mr-2"></i>Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Table Card -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            @if ($dendas->count() > 0)
                <x-ui.table :headers="['Member', 'Peminjaman', 'Jumlah Denda', 'Hari Terlambat', 'Status', 'Aksi']">
                    @forelse($dendas as $denda)
                        <tr>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                {{ $denda->member->user->name ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $denda->peminjaman->buku->judul ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-sm font-bold text-right text-gray-900">
                                Rp {{ number_format($denda->jumlah, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $denda->peminjaman->getDaysOverdue() ?? '-' }} hari
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-3 py-1 inline-flex text-xs font-semibold rounded-full
                                    {{ $denda->status === 'lunas' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $denda->status === 'lunas' ? '✓ Lunas' : '⏳ Belum Lunas' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right text-sm">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('dendas.show', $denda) }}"
                                        class="text-blue-600 hover:text-blue-900">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                Belum ada denda
                            </td>
                        </tr>
                    @endforelse
                </x-ui.table>

                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $dendas->links() }}
                </div>
            @else
                <div class="px-6 py-12 text-center">
                    <i class="fas fa-check-circle text-4xl text-green-300 mb-4"></i>
                    <p class="text-gray-600 text-lg">Tidak ada denda</p>
                </div>
            @endif
        </div>
    </div>
</x.layout.dashboard>

<!-- User Borrowing List in Dashboard -->
<x-layout.dashboard title="Peminjaman Saya">
    <div class="space-y-6">
        <!-- Header -->
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Peminjaman Saya</h1>
            <p class="text-gray-600 mt-2">Daftar buku yang sedang Anda pinjam</p>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
                <p class="text-gray-600 text-sm font-medium">Peminjaman Aktif</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">
                    {{ $activeBorrows }}
                </p>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-orange-500">
                <p class="text-gray-600 text-sm font-medium">Terlambat</p>
                <p class="text-3xl font-bold text-orange-600 mt-2">
                    {{ $overdueBorrows }}
                </p>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500">
                <p class="text-gray-600 text-sm font-medium">Denda Belum Lunas</p>
                <p class="text-3xl font-bold text-red-600 mt-2">
                    Rp {{ number_format($totalPenalties, 0, ',', '.') }}
                </p>
            </div>
        </div>

        <!-- Borrowing List -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-xl font-bold text-gray-900">Riwayat Peminjaman</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Judul Buku</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Tgl Pinjam</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Tgl Kembali</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Status</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Hari Sisa</th>
                            <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($borrowings as $borrow)
                            <tr class="border-b border-gray-200 hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    <div class="font-semibold">{{ $borrow->buku->judul }}</div>
                                    <div class="text-xs text-gray-500">{{ $borrow->buku->penulis }}</div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $borrow->tanggal_pinjam->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    @if ($borrow->status === 'dikembalikan')
                                        {{ $borrow->tanggal_kembali_aktual->format('d M Y') }}
                                    @else
                                        {{ $borrow->tanggal_kembali_rencana->format('d M Y') }}
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    @if ($borrow->status === 'dipinjam')
                                        <span
                                            class="inline-block px-3 py-1 rounded-full text-xs font-semibold
                                            {{ $borrow->tanggal_kembali_rencana < now() ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800' }}">
                                            {{ $borrow->tanggal_kembali_rencana < now() ? 'Terlambat' : 'Aktif' }}
                                        </span>
                                    @else
                                        <span
                                            class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                            Dikembalikan
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600 text-center">
                                    @if ($borrow->status === 'dikembalikan')
                                        <span class="text-gray-400">-</span>
                                    @else
                                        @php
                                            $daysLeft = now()->diffInDays($borrow->tanggal_kembali_rencana, false);
                                            $isOverdue = $daysLeft < 0;
                                        @endphp
                                        <span
                                            class="font-semibold {{ $isOverdue ? 'text-red-600' : 'text-gray-900' }}">
                                            {{ abs($daysLeft) }} hari {{ $isOverdue ? 'lalu' : 'lagi' }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-center">
                                    @if ($borrow->status === 'dipinjam')
                                        <a href="{{ route('peminjamans.show', $borrow->id) }}"
                                            class="text-blue-600 hover:text-blue-700 font-semibold">
                                            Lihat
                                        </a>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    <i class="fas fa-inbox text-3xl mb-3"></i>
                                    <p class="font-semibold">Belum ada riwayat peminjaman</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($borrowings->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $borrowings->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layout.dashboard>

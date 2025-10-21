<!-- Peminjaman Show View -->
<x-layout.dashboard title="Detail Peminjaman">
    <div class="grid grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="col-span-2 space-y-6">
            <!-- Peminjaman Card -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">{{ $peminjaman->buku->judul ?? '-' }}</h1>
                        <p class="text-gray-600 mt-1">Member: {{ $peminjaman->member->user->name ?? '-' }}</p>
                    </div>
                    <span
                        class="px-3 py-1 inline-flex text-sm font-semibold rounded-full
                        {{ $peminjaman->status === 'dipinjam' ? 'bg-blue-100 text-blue-800' : ($peminjaman->status === 'dikembalikan' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800') }}">
                        {{ ucfirst(str_replace('_', ' ', $peminjaman->status)) }}
                    </span>
                </div>

                <!-- Info Buku -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Buku</h3>
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <p class="text-sm text-gray-600">Judul</p>
                            <p class="font-medium text-gray-900">{{ $peminjaman->buku->judul ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Pengarang</p>
                            <p class="font-medium text-gray-900">{{ $peminjaman->buku->pengarang ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Kategori</p>
                            <p class="font-medium text-gray-900">{{ $peminjaman->buku->kategori->nama ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">ISBN</p>
                            <p class="font-medium text-gray-900">{{ $peminjaman->buku->isbn ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Info Peminjaman -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Peminjaman</h3>
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <p class="text-sm text-gray-600">Tanggal Pinjam</p>
                            <p class="font-medium text-gray-900">{{ $peminjaman->tanggal_pinjam->format('d M Y') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Kembali Rencana</p>
                            <p
                                class="font-medium {{ $peminjaman->isOverdue() && $peminjaman->status === 'dipinjam' ? 'text-red-600' : 'text-gray-900' }}">
                                {{ $peminjaman->tanggal_kembali_rencana->format('d M Y') }}
                                @if ($peminjaman->isOverdue() && $peminjaman->status === 'dipinjam')
                                    <span class="text-red-600 text-sm">(Terlambat {{ $peminjaman->getDaysOverdue() }}
                                        hari)</span>
                                @endif
                            </p>
                        </div>
                        @if ($peminjaman->tanggal_kembali_aktual)
                            <div>
                                <p class="text-sm text-gray-600">Kembali Aktual</p>
                                <p class="font-medium text-gray-900">
                                    {{ $peminjaman->tanggal_kembali_aktual->format('d M Y') }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Denda (jika ada) -->
                @if ($peminjaman->denda)
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">⚠️ Denda</h3>
                        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                            <p class="text-red-800">
                                <span class="font-bold text-lg">Rp
                                    {{ number_format($peminjaman->denda->jumlah, 0, ',', '.') }}</span>
                            </p>
                            <p class="text-sm text-red-700">
                                Status:
                                <span class="font-semibold">
                                    {{ $peminjaman->denda->status === 'lunas' ? '✓ Lunas' : '⏳ Belum Lunas' }}
                                </span>
                            </p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Aksi -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Aksi</h3>
                <div class="space-y-2">
                    @if ($peminjaman->status === 'dipinjam')
                        <form action="{{ route('peminjamans.return', $peminjaman) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full btn btn-success"
                                onclick="return confirm('Konfirmasi pengembalian buku?')">
                                <i class="fas fa-undo mr-2"></i>Kembalikan Buku
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('peminjamans.index') }}" class="block btn btn-secondary text-center">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali
                    </a>
                </div>
            </div>

            <!-- Info Member -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Member</h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-600">Nama</p>
                        <p class="font-medium text-gray-900">{{ $peminjaman->member->user->name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Email</p>
                        <p class="font-medium text-gray-900">{{ $peminjaman->member->user->email ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">No. Identitas</p>
                        <p class="font-medium text-gray-900">{{ $peminjaman->member->nomor_identitas }}</p>
                    </div>
                    <a href="{{ route('members.show', $peminjaman->member) }}"
                        class="block text-blue-600 hover:text-blue-900 text-sm">
                        Lihat Detail Member →
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-layout.dashboard>

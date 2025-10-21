<!-- Denda Show View -->
<x.layout.dashboard title="Detail Denda">
    <div class="grid grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="col-span-2 space-y-6">
            <!-- Denda Card -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Denda Keterlambatan</h1>
                        <p class="text-gray-600 mt-1">{{ $denda->member->user->name ?? '-' }}</p>
                    </div>
                    <span
                        class="px-3 py-1 inline-flex text-sm font-semibold rounded-full
                        {{ $denda->status === 'lunas' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $denda->status === 'lunas' ? '✓ Lunas' : '⏳ Belum Lunas' }}
                    </span>
                </div>

                <!-- Denda Amount -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <p class="text-sm text-gray-600 mb-2">Jumlah Denda</p>
                    <p class="text-5xl font-bold text-red-600">Rp {{ number_format($denda->jumlah, 0, ',', '.') }}</p>
                </div>

                <!-- Info Peminjaman -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Peminjaman</h3>
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <p class="text-sm text-gray-600">Buku</p>
                            <p class="font-medium text-gray-900">{{ $denda->peminjaman->buku->judul ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Tanggal Pinjam</p>
                            <p class="font-medium text-gray-900">
                                {{ $denda->peminjaman->tanggal_pinjam->format('d M Y') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Kembali Rencana</p>
                            <p class="font-medium text-gray-900">
                                {{ $denda->peminjaman->tanggal_kembali_rencana->format('d M Y') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Kembali Aktual</p>
                            <p
                                class="font-medium {{ !$denda->peminjaman->tanggal_kembali_aktual ? 'text-red-600' : 'text-gray-900' }}">
                                {{ $denda->peminjaman->tanggal_kembali_aktual ? $denda->peminjaman->tanggal_kembali_aktual->format('d M Y') : '⏳ Belum Dikembalikan' }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Payment Details -->
                @if ($denda->status === 'lunas')
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">✓ Pembayaran Denda</h3>
                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <p class="text-sm text-gray-600">Tanggal Pembayaran</p>
                                <p class="font-medium text-gray-900">
                                    {{ $denda->tanggal_pembayaran->format('d M Y H:i') }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Status</p>
                                <p class="font-medium text-green-600">✓ Sudah Lunas</p>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Denda Belum Dibayar</h3>
                        <p class="text-red-600 text-sm">Silakan melakukan pembayaran untuk menyelesaikan denda ini.</p>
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
                    @if ($denda->status === 'belum_lunas')
                        <form action="{{ route('dendas.mark-as-paid', $denda) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="w-full btn btn-success"
                                onclick="return confirm('Konfirmasi pembayaran denda?')">
                                <i class="fas fa-check mr-2"></i>Tandai Lunas
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('dendas.index') }}" class="block btn btn-secondary text-center">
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
                        <p class="font-medium text-gray-900">{{ $denda->member->user->name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Email</p>
                        <p class="font-medium text-gray-900">{{ $denda->member->user->email ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">No. Identitas</p>
                        <p class="font-medium text-gray-900">{{ $denda->member->nomor_identitas }}</p>
                    </div>
                    <a href="{{ route('members.show', $denda->member) }}"
                        class="block text-blue-600 hover:text-blue-900 text-sm">
                        Lihat Detail Member →
                    </a>
                </div>
            </div>

            <!-- Calculation Info -->
            <div class="bg-blue-50 rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Perhitungan</h3>
                <div class="space-y-2 text-sm">
                    <p class="text-gray-700">
                        <span class="font-medium">Hari terlambat:</span>
                        <span class="font-bold">{{ $denda->peminjaman->getDaysOverdue() }} hari</span>
                    </p>
                    <p class="text-gray-700">
                        <span class="font-medium">Tarif denda:</span>
                        <span class="font-bold">Rp 5.000 / hari</span>
                    </p>
                    <p class="text-gray-700">
                        <span class="font-medium">Total:</span>
                        <span class="font-bold">{{ $denda->peminjaman->getDaysOverdue() }} × Rp 5.000</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</x.layout.dashboard>

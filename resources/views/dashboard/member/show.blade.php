<!-- Member Show View -->
<x-layout.dashboard title="Detail Member">
    <div class="grid grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="col-span-2 space-y-6">
            <!-- Member Card -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">{{ $member->user->name ?? '-' }}</h1>
                        <p class="text-gray-600 mt-1">{{ $member->user->email ?? '-' }}</p>
                    </div>
                    @can('update', $member)
                        <a href="{{ route('members.edit', $member) }}" class="btn btn-warning">
                            <i class="fas fa-edit mr-2"></i>Edit
                        </a>
                    @endcan
                </div>

                <!-- Info -->
                <div class="grid grid-cols-2 gap-6 mt-6 pt-6 border-t border-gray-200">
                    <div>
                        <p class="text-sm text-gray-600">No. Identitas</p>
                        <p class="font-medium text-gray-900">{{ $member->nomor_identitas }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">No. Telepon</p>
                        <p class="font-medium text-gray-900">{{ $member->telepon ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Status</p>
                        <p class="font-medium">
                            <span
                                class="px-3 py-1 inline-flex text-xs font-semibold rounded-full
                                {{ $member->status === 'aktif' ? 'bg-green-100 text-green-800' : ($member->status === 'nonaktif' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                {{ ucfirst($member->status) }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Tanggal Daftar</p>
                        <p class="font-medium text-gray-900">{{ $member->tanggal_daftar->format('d M Y') }}</p>
                    </div>
                </div>

                <!-- Alamat -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <p class="text-sm text-gray-600 mb-2">Alamat</p>
                    <p class="text-gray-900">{{ $member->alamat ?? 'Tidak ada' }}</p>
                </div>
            </div>

            <!-- Peminjaman Aktif -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">📚 Peminjaman Aktif</h2>
                @if ($details['active_loans'] > 0)
                    <div class="space-y-3">
                        @foreach ($member->peminjamans()->where('status', 'dipinjam')->with('buku')->get() as $pinjam)
                            <div class="border border-gray-200 rounded-lg p-4 flex justify-between items-center">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $pinjam->buku->judul }}</p>
                                    <p class="text-sm text-gray-600">
                                        Dipinjam: {{ $pinjam->tanggal_pinjam->format('d M Y') }} |
                                        Kembali: {{ $pinjam->tanggal_kembali_rencana->format('d M Y') }}
                                    </p>
                                    @if ($pinjam->isOverdue())
                                        <p class="text-sm text-red-600 font-medium">⚠️ Terlambat
                                            {{ $pinjam->getDaysOverdue() }} hari</p>
                                    @endif
                                </div>
                                <a href="{{ route('peminjamans.show', $pinjam) }}"
                                    class="text-blue-600 hover:text-blue-900">
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-600 text-center py-4">Tidak ada peminjaman aktif</p>
                @endif
            </div>

            <!-- Denda -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">⚠️ Denda</h2>
                @if ($details['unpaid_penalties'] > 0)
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
                        <p class="text-red-800 font-bold">Total Denda: Rp
                            {{ number_format($details['unpaid_penalties'], 0, ',', '.') }}</p>
                    </div>
                    <div class="space-y-3">
                        @foreach ($member->dendas()->where('status', 'belum_lunas')->get() as $denda)
                            <div class="border border-gray-200 rounded-lg p-4 flex justify-between items-center">
                                <div>
                                    <p class="font-medium text-gray-900">Rp
                                        {{ number_format($denda->jumlah, 0, ',', '.') }}</p>
                                    <p class="text-sm text-gray-600">{{ $denda->peminjaman->buku->judul ?? '-' }}</p>
                                </div>
                                <a href="{{ route('dendas.show', $denda) }}" class="text-blue-600 hover:text-blue-900">
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-center py-4 text-green-600">✓ Tidak ada denda</p>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Statistik -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Statistik</h3>
                <div class="space-y-4">
                    <div class="text-center border-b pb-4">
                        <div class="text-3xl font-bold text-blue-600">{{ $details['active_loans'] }}</div>
                        <p class="text-gray-600 text-sm">Pinjaman Aktif</p>
                    </div>
                    <div class="text-center border-b pb-4">
                        <div class="text-3xl font-bold text-purple-600">{{ $details['total_loans'] }}</div>
                        <p class="text-gray-600 text-sm">Total Pinjaman</p>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-red-600">
                            {{ $details['has_unpaid_penalties'] ? '⚠️' : '✓' }}</div>
                        <p class="text-gray-600 text-sm">Status Denda</p>
                    </div>
                </div>
            </div>

            <!-- Aksi -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Aksi</h3>
                <div class="space-y-2">
                    <a href="{{ route('members.index') }}" class="block btn btn-secondary text-center">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-layout.dashboard>

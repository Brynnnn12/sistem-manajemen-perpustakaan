<!-- Member Index View -->
<x-layout.dashboard title="Daftar Member">
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">👥 Daftar Member</h1>
                <p class="text-gray-600 mt-1">Kelola member perpustakaan</p>
            </div>
        </div>

        <!-- Search & Filter -->
        <div class="bg-white rounded-lg shadow-md p-4">
            <form action="{{ route('members.index') }}" method="GET" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <input type="text" name="search" placeholder="Cari nama atau email..."
                            value="{{ request('search') }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" />
                    </div>
                    <div>
                        <select name="status"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Semua Status</option>
                            <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif
                            </option>
                            <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>
                                Suspended</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-full">
                        <i class="fas fa-search mr-2"></i>Cari
                    </button>
                </div>
            </form>
        </div>

        <!-- Table Card -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            @if ($members->count() > 0)
                <x-ui.table :headers="['Nama', 'Email', 'No. Identitas', 'Status', 'Pinjaman Aktif', 'Aksi']">
                    @forelse($members as $member)
                        <tr>
                            <td class="px-6 py-4">
                                <span class="text-sm font-medium text-gray-900">{{ $member->user->name ?? '-' }}</span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $member->user->email ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $member->nomor_identitas }}</td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-3 py-1 inline-flex text-xs font-semibold rounded-full
                                    {{ $member->status === 'aktif' ? 'bg-green-100 text-green-800' : ($member->status === 'nonaktif' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                    {{ ucfirst($member->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm font-medium">{{ $member->activeLoanCount() }}</span>
                            </td>
                            <td class="px-6 py-4 text-right text-sm">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('members.show', $member) }}"
                                        class="text-blue-600 hover:text-blue-900">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @can('update', $member)
                                        <a href="{{ route('members.edit', $member) }}"
                                            class="text-yellow-600 hover:text-yellow-900">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                <i class="fas fa-inbox text-3xl mb-2"></i>
                                <p>Belum ada member</p>
                            </td>
                        </tr>
                    @endforelse
                </x-ui.table>

                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $members->links() }}
                </div>
            @else
                <div class="px-6 py-12 text-center">
                    <i class="fas fa-users text-4xl text-gray-300 mb-4"></i>
                    <p class="text-gray-600 text-lg">Belum ada member</p>
                </div>
            @endif
        </div>
    </div>
</x-layout.dashboard>

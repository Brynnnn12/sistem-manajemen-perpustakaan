<!-- Peminjaman Create View -->
<x-layout.dashboard title="Buat Peminjaman">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h1 class="text-2xl font-bold text-gray-900 mb-6">Buat Peminjaman Baru</h1>

            <form action="{{ route('peminjamans.store') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Member -->
                <div>
                    <label for="member_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Member <span class="text-red-500">*</span>
                    </label>
                    <select id="member_id" name="member_id"
                        class="w-full px-4 py-2 border {{ $errors->has('member_id') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                        <option value="">-- Pilih Member --</option>
                        @foreach (\App\Models\Member::where('status', 'aktif')->with('user')->get() as $member)
                            <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
                                {{ $member->user->name ?? '-' }} ({{ $member->nomor_identitas }})
                            </option>
                        @endforeach
                    </select>
                    @error('member_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Buku -->
                <div>
                    <label for="buku_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Buku <span class="text-red-500">*</span>
                    </label>
                    <select id="buku_id" name="buku_id"
                        class="w-full px-4 py-2 border {{ $errors->has('buku_id') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                        <option value="">-- Pilih Buku --</option>
                        @foreach (\App\Models\Buku::where('stok_tersedia', '>', 0)->get() as $buku)
                            <option value="{{ $buku->id }}" {{ old('buku_id') == $buku->id ? 'selected' : '' }}>
                                {{ $buku->judul }} ({{ $buku->stok_tersedia }} tersedia)
                            </option>
                        @endforeach
                    </select>
                    @error('buku_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Durasi Peminjaman -->
                <div>
                    <label for="duration_days" class="block text-sm font-medium text-gray-700 mb-2">
                        Durasi Peminjaman (hari)
                    </label>
                    <input type="number" id="duration_days" name="duration_days"
                        value="{{ old('duration_days', 14) }}" min="1" max="90"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" />
                    <p class="text-sm text-gray-600 mt-1">Durasi standar: 14 hari</p>
                </div>

                <!-- Buttons -->
                <div class="flex gap-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-2"></i>Buat Peminjaman
                    </button>
                    <a href="{{ route('peminjamans.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times mr-2"></i>Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-layout.dashboard>

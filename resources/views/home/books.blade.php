<!-- All Books Page -->
<x-layout.home title="Semua Buku - Perpustakaan Digital">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h1 class="text-4xl font-bold text-gray-900 mb-2">Semua Koleksi Buku</h1>
                    <p class="text-gray-600">Jelajahi koleksi buku terlengkap kami</p>
                </div>
                <a href="{{ route('home.index') }}" class="text-blue-600 hover:text-blue-700 font-semibold">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali ke Beranda
                </a>
            </div>
        </div>

        <!-- Search & Filter -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Search by Title -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Cari Judul Buku</label>
                    <form method="GET" class="flex">
                        <input type="text" name="search" placeholder="Cari buku..." value="{{ request('search') }}"
                            class="flex-1 px-4 py-2 border border-gray-300 rounded-l-lg focus:ring-2 focus:ring-blue-500">
                        <button type="submit"
                            class="bg-blue-600 text-white px-4 py-2 rounded-r-lg hover:bg-blue-700 transition">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                </div>

                <!-- Filter by Category -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                    <form method="GET" class="flex">
                        <select name="kategori" onchange="this.form.submit()"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="">Semua Kategori</option>
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori->id }}"
                                    {{ request('kategori') == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama }} ({{ $kategori->bukus_count ?? 0 }})
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>

                <!-- Sort -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Urutkan</label>
                    <form method="GET" class="flex">
                        <select name="sort" onchange="this.form.submit()"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Terbaru
                            </option>
                            <option value="populer" {{ request('sort') == 'populer' ? 'selected' : '' }}>Paling Populer
                            </option>
                            <option value="stok" {{ request('sort') == 'stok' ? 'selected' : '' }}>Stok Tersedia
                            </option>
                        </select>
                    </form>
                </div>
            </div>
        </div>

        <!-- Results Info -->
        <div class="mb-6">
            <p class="text-gray-600">
                Menampilkan <span class="font-bold">{{ $books->count() }}</span> dari
                <span class="font-bold">{{ $totalBooks }}</span> buku
                @if (request('search'))
                    dengan pencarian "<span class="font-bold">{{ request('search') }}</span>"
                @endif
            </p>
        </div>

        <!-- Books Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            @forelse($books as $book)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                    <!-- Book Cover -->
                    <div class="bg-gray-200 h-56 flex items-center justify-center overflow-hidden">
                        @if ($book->cover_image)
                            <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->judul }}"
                                class="w-full h-full object-cover hover:scale-110 transition-transform duration-300">
                        @else
                            <div class="text-center">
                                <i class="fas fa-book text-gray-400 text-5xl mb-2"></i>
                                <p class="text-gray-400 text-sm">No Cover</p>
                            </div>
                        @endif
                    </div>

                    <!-- Book Info -->
                    <div class="p-4">
                        <h3 class="font-bold text-gray-900 mb-1 line-clamp-2 text-sm">{{ $book->judul }}</h3>
                        <p class="text-xs text-gray-600 mb-2">{{ $book->penulis ?? 'Penulis Tidak Diketahui' }}</p>

                        <div class="mb-3">
                            <span
                                class="inline-block bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-semibold">
                                {{ $book->kategori->nama ?? 'Uncategorized' }}
                            </span>
                        </div>

                        <!-- Stock Status -->
                        <div class="mb-3 text-sm">
                            <div class="flex justify-between mb-1">
                                <span class="text-gray-600">Stok:</span>
                                <span
                                    class="font-bold {{ $book->stok_tersedia > 0 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $book->stok_tersedia }}/{{ $book->stok }}
                                </span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-1.5">
                                <div class="bg-green-600 h-1.5 rounded-full"
                                    style="width: {{ ($book->stok_tersedia / $book->stok) * 100 }}%"></div>
                            </div>
                        </div>

                        <!-- ISBN & Year -->
                        <div class="text-xs text-gray-500 mb-3 space-y-1">
                            <p><span class="font-semibold">ISBN:</span> {{ $book->isbn ?? '-' }}</p>
                            <p><span class="font-semibold">Tahun:</span> {{ $book->tahun_terbit ?? '-' }}</p>
                        </div>

                        <!-- Action Button -->
                        @auth
                            @if ($book->stok_tersedia > 0)
                                <button type="button" onclick="borrowBook({{ $book->id }}, '{{ $book->judul }}')"
                                    class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 transition text-center text-sm font-semibold">
                                    <i class="fas fa-plus-circle mr-1"></i>Pinjam
                                </button>
                            @else
                                <button disabled
                                    class="w-full bg-gray-300 text-gray-600 py-2 rounded-lg cursor-not-allowed text-sm font-semibold">
                                    <i class="fas fa-ban mr-1"></i>Stok Habis
                                </button>
                            @endif
                        @else
                            <a href="{{ route('login') }}"
                                class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition text-center block text-sm font-semibold">
                                <i class="fas fa-sign-in-alt mr-1"></i>Login
                            </a>
                        @endauth
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16">
                    <i class="fas fa-inbox text-gray-400 text-6xl mb-4"></i>
                    <p class="text-gray-600 text-xl font-semibold">Buku tidak ditemukan</p>
                    <p class="text-gray-500">Coba ubah filter atau pencarian Anda</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="flex justify-center">
            {{ $books->links() }}
        </div>
    </div>
</x-layout.home>

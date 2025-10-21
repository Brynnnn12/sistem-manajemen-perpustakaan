<!-- Daftar Buku Section -->
<section id="buku" class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Koleksi Buku Terbaru</h2>
            <p class="text-lg text-gray-600 mb-6">Jelajahi koleksi buku terlengkap kami dengan berbagai kategori menarik
            </p>
            <a href="{{ route('home.books') }}"
                class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-semibold">
                <i class="fas fa-book mr-2"></i>Lihat Semua Buku
            </a>
        </div>

        <!-- Books Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($recentBooks ?? [] as $book)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                    <!-- Book Cover -->
                    <div class="bg-gray-200 h-48 flex items-center justify-center overflow-hidden">
                        @if ($book->cover_image)
                            <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->judul }}"
                                class="w-full h-full object-cover">
                        @else
                            <div class="text-center">
                                <i class="fas fa-book text-gray-400 text-4xl mb-2"></i>
                                <p class="text-gray-400 text-sm">No Cover</p>
                            </div>
                        @endif
                    </div>

                    <!-- Book Info -->
                    <div class="p-4">
                        <h3 class="font-bold text-gray-900 mb-2 line-clamp-2">{{ $book->judul }}</h3>
                        <p class="text-sm text-gray-600 mb-2">{{ $book->penulis ?? 'Unknown' }}</p>

                        <div class="mb-3">
                            <span
                                class="inline-block bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs font-semibold">
                                {{ $book->kategori->nama ?? 'Uncategorized' }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <span class="text-sm text-gray-600">Stok: </span>
                                <span
                                    class="font-bold {{ $book->stok_tersedia > 0 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $book->stok_tersedia }}
                                </span>
                            </div>
                        </div>

                        @auth
                            @if ($book->stok_tersedia > 0)
                                <button type="button" onclick="borrowBook({{ $book->id }}, '{{ $book->judul }}')"
                                    class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 transition text-center text-sm font-semibold">
                                    <i class="fas fa-plus-circle mr-1"></i>Pinjam
                                </button>
                            @else
                                <button disabled
                                    class="w-full bg-gray-300 text-gray-600 py-2 rounded-lg cursor-not-allowed text-sm font-semibold">
                                    <i class="fas fa-ban mr-1"></i>Habis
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
                <div class="col-span-full text-center py-12">
                    <i class="fas fa-inbox text-gray-400 text-5xl mb-4"></i>
                    <p class="text-gray-600 text-lg">Belum ada koleksi buku</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

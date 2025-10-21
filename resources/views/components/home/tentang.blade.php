<!-- Tentang Kami Section -->
<section id="tentang" class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Tentang Kami</h2>
            <p class="text-lg text-gray-600">Mengenal lebih jauh tentang Sistem Manajemen Perpustakaan Digital kami</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <!-- Left Content -->
            <div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Perpustakaan Digital Modern</h3>
                <p class="text-gray-600 mb-4 leading-relaxed">
                    Kami menyediakan solusi manajemen perpustakaan yang komprehensif dan mudah digunakan. Dengan
                    teknologi terkini, kami memastikan pengalaman pengguna yang optimal dalam mengakses koleksi buku.
                </p>
                <p class="text-gray-600 mb-6 leading-relaxed">
                    Sistem kami dirancang untuk memenuhi kebutuhan perpustakaan modern, dari peminjaman hingga
                    pengembalian buku, dengan integrasi pembayaran denda yang otomatis.
                </p>

                <div class="space-y-4">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <i class="fas fa-check-circle text-green-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <h4 class="text-lg font-semibold text-gray-900">Mudah Digunakan</h4>
                            <p class="text-gray-600">Interface intuitif yang memudahkan navigasi dan pencarian buku</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <i class="fas fa-check-circle text-green-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <h4 class="text-lg font-semibold text-gray-900">Aman & Terpercaya</h4>
                            <p class="text-gray-600">Data member dan transaksi dijaga dengan enkripsi tingkat enterprise
                            </p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <i class="fas fa-check-circle text-green-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <h4 class="text-lg font-semibold text-gray-900">Dukungan 24/7</h4>
                            <p class="text-gray-600">Tim support yang siap membantu menyelesaikan masalah Anda</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Image/Stats -->
            <div class="bg-white rounded-lg shadow-lg p-8">
                <div class="grid grid-cols-2 gap-6">
                    <div class="text-center">
                        <h4 class="text-4xl font-bold text-blue-600 mb-2">{{ \App\Models\Buku::count() ?? 0 }}</h4>
                        <p class="text-gray-600">Koleksi Buku</p>
                    </div>
                    <div class="text-center">
                        <h4 class="text-4xl font-bold text-green-600 mb-2">{{ \App\Models\Member::count() ?? 0 }}</h4>
                        <p class="text-gray-600">Member Aktif</p>
                    </div>
                    <div class="text-center">
                        <h4 class="text-4xl font-bold text-orange-600 mb-2">
                            {{ \App\Models\Peminjaman::where('status', 'dipinjam')->count() ?? 0 }}</h4>
                        <p class="text-gray-600">Peminjaman Aktif</p>
                    </div>
                    <div class="text-center">
                        <h4 class="text-4xl font-bold text-purple-600 mb-2">{{ \App\Models\Kategori::count() ?? 0 }}
                        </h4>
                        <p class="text-gray-600">Kategori</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

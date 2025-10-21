<!-- Kontak Section -->
<section id="kontak" class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Hubungi Kami</h2>
            <p class="text-lg text-gray-600">Kami siap membantu Anda dengan pertanyaan atau masalah apapun</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            <!-- Contact Info 1 -->
            <div class="bg-white rounded-lg shadow-md p-8 text-center hover:shadow-lg transition-shadow">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-map-marker-alt text-blue-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Alamat</h3>
                <p class="text-gray-600">Jl. Perpustakaan No. 123<br>Jakarta, Indonesia 12345</p>
            </div>

            <!-- Contact Info 2 -->
            <div class="bg-white rounded-lg shadow-md p-8 text-center hover:shadow-lg transition-shadow">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-phone text-green-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Telepon</h3>
                <p class="text-gray-600">
                    <a href="tel:+6212345678" class="hover:text-blue-600">(021) 1234-5678</a><br>
                    <a href="tel:+62812345678" class="hover:text-blue-600">(0812) 345-6789</a>
                </p>
            </div>

            <!-- Contact Info 3 -->
            <div class="bg-white rounded-lg shadow-md p-8 text-center hover:shadow-lg transition-shadow">
                <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-envelope text-purple-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Email</h3>
                <p class="text-gray-600">
                    <a href="mailto:info@perpustakaan.com" class="hover:text-blue-600">info@perpustakaan.com</a><br>
                    <a href="mailto:support@perpustakaan.com" class="hover:text-blue-600">support@perpustakaan.com</a>
                </p>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="bg-white rounded-lg shadow-md p-8 max-w-2xl mx-auto">
            <h3 class="text-2xl font-bold text-gray-900 mb-6 text-center">Kirim Pesan Kepada Kami</h3>
            <form class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama</label>
                        <input type="text" placeholder="Nama Anda"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input type="email" placeholder="Email Anda"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Subjek</label>
                    <input type="text" placeholder="Subjek Pesan"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pesan</label>
                    <textarea rows="5" placeholder="Tulis pesan Anda di sini..."
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                </div>

                <button type="submit"
                    class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition font-semibold">
                    <i class="fas fa-paper-plane mr-2"></i>Kirim Pesan
                </button>
            </form>
        </div>

        <!-- Business Hours -->
        <div class="mt-12 bg-blue-50 rounded-lg p-8 border-l-4 border-blue-600">
            <h3 class="text-2xl font-bold text-gray-900 mb-4">Jam Operasional</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="font-semibold text-gray-900 mb-2">Hari Kerja</h4>
                    <p class="text-gray-600">Senin - Jumat: 08:00 - 17:00</p>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900 mb-2">Hari Istimewa</h4>
                    <p class="text-gray-600">Sabtu - Minggu: 10:00 - 15:00</p>
                </div>
            </div>
        </div>
    </div>
</section>

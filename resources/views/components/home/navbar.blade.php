<!-- Navigation Bar -->
<nav class="bg-white shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <div class="flex items-center space-x-2">
                <i class="fas fa-book text-2xl text-blue-600"></i>
                <span class="text-xl font-bold text-gray-900">Perpustakaan Digital</span>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden md:flex space-x-8">
                <a href="#home" class="text-gray-700 hover:text-blue-600 transition font-medium">Beranda</a>
                <a href="#tentang" class="text-gray-700 hover:text-blue-600 transition font-medium">Tentang Kami</a>
                <a href="#buku" class="text-gray-700 hover:text-blue-600 transition font-medium">Koleksi Buku</a>
                <a href="#kontak" class="text-gray-700 hover:text-blue-600 transition font-medium">Kontak</a>
            </div>

            <!-- Auth Buttons -->
            <div class="flex items-center space-x-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-blue-600 font-medium">
                        <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit"
                            class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">
                            <i class="fas fa-sign-out-alt mr-2"></i>Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                        class="text-gray-700 hover:text-blue-600 font-medium transition">Login</a>
                    <a href="{{ route('register') }}"
                        class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">Daftar</a>
                @endauth
            </div>

            <!-- Mobile Menu Button -->
            <div class="md:hidden">
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-gray-700 hover:text-blue-600">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-data="{ mobileMenuOpen: false }" x-show="mobileMenuOpen" class="md:hidden pb-4 space-y-2">
            <a href="#home" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 rounded transition">Beranda</a>
            <a href="#tentang" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 rounded transition">Tentang
                Kami</a>
            <a href="#buku" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 rounded transition">Koleksi Buku</a>
            <a href="#kontak" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 rounded transition">Kontak</a>
        </div>
    </div>
</nav>

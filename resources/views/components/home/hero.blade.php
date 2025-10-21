<!-- Hero Section -->
<section
    class="relative min-h-screen flex items-center justify-center px-4 pt-20 bg-gradient-to-br from-blue-900 via-blue-800 to-purple-900">
    <!-- Animated Background Elements -->
    <div class="absolute inset-0 overflow-hidden">
        <div
            class="absolute top-1/4 left-1/4 w-96 h-96 bg-blue-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-float">
        </div>
        <div class="absolute top-1/3 right-1/4 w-96 h-96 bg-purple-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-float"
            style="animation-delay: 2s;"></div>
        <div class="absolute bottom-0 left-1/2 w-96 h-96 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-float"
            style="animation-delay: 4s;"></div>
    </div>

    <div class="relative z-10 max-w-6xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <!-- Left Content -->
            <div class="space-y-6 animate-slide-up">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-blue-400 rounded-full flex items-center justify-center">
                        <i class="fas fa-book text-white text-2xl"></i>
                    </div>
                    <span class="text-blue-300 font-semibold text-lg">Perpustakaan Digital Modern</span>
                </div>

                <h1 class="text-5xl md:text-6xl font-bold text-white leading-tight">
                    Jelajahi Dunia <span
                        class="bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">Pengetahuan</span>
                </h1>

                <p class="text-xl text-blue-100 leading-relaxed max-w-lg">
                    Temukan ribuan koleksi buku berkualitas dari berbagai kategori. Pinjam, baca, dan kembangkan wawasan
                    Anda dengan mudah melalui platform perpustakaan digital kami.
                </p>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-4 pt-4">
                    <div class="bg-white/10 backdrop-blur-md rounded-lg p-4 border border-white/20">
                        <h3 class="text-2xl font-bold text-white">{{ \App\Models\Buku::count() ?? 0 }}</h3>
                        <p class="text-blue-200 text-sm">Koleksi Buku</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md rounded-lg p-4 border border-white/20">
                        <h3 class="text-2xl font-bold text-white">{{ \App\Models\Member::count() ?? 0 }}</h3>
                        <p class="text-blue-200 text-sm">Member Aktif</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md rounded-lg p-4 border border-white/20">
                        <h3 class="text-2xl font-bold text-white">{{ \App\Models\Kategori::count() ?? 0 }}</h3>
                        <p class="text-blue-200 text-sm">Kategori</p>
                    </div>
                </div>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 pt-6 animate-slide-up" style="animation-delay: 0.2s;">
                    <a href="{{ route('home.books') }}"
                        class="inline-flex items-center justify-center px-8 py-4 text-lg font-semibold text-white bg-gradient-to-r from-blue-500 to-purple-500 rounded-lg hover:from-blue-600 hover:to-purple-600 transform hover:scale-105 transition-all duration-200 shadow-lg hover:shadow-2xl">
                        <i class="fas fa-book mr-2"></i>
                        Jelajahi Koleksi
                    </a>
                    @auth
                        <a href="{{ route('dashboard') }}"
                            class="inline-flex items-center justify-center px-8 py-4 text-lg font-semibold text-blue-600 bg-white rounded-lg hover:bg-gray-100 transform hover:scale-105 transition-all duration-200 shadow-lg hover:shadow-2xl">
                            <i class="fas fa-tachometer-alt mr-2"></i>
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="inline-flex items-center justify-center px-8 py-4 text-lg font-semibold text-white border-2 border-white rounded-lg hover:bg-white/10 transform hover:scale-105 transition-all duration-200">
                            <i class="fas fa-sign-in-alt mr-2"></i>
                            Login
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Right Illustration -->
            <div class="relative animate-slide-up" style="animation-delay: 0.3s;">
                <div class="relative">
                    <!-- Floating Books -->
                    <div class="relative h-96 flex items-center justify-center">
                        <!-- Back Books -->
                        <div
                            class="absolute top-0 right-10 w-24 h-32 bg-gradient-to-br from-purple-400 to-purple-600 rounded-lg shadow-2xl transform -rotate-12 opacity-70 hover:opacity-90 transition-opacity">
                        </div>
                        <div
                            class="absolute bottom-10 left-5 w-24 h-32 bg-gradient-to-br from-blue-400 to-blue-600 rounded-lg shadow-2xl transform rotate-6 opacity-70 hover:opacity-90 transition-opacity">
                        </div>

                        <!-- Front Book -->
                        <div
                            class="relative w-32 h-44 bg-gradient-to-br from-emerald-400 to-emerald-600 rounded-xl shadow-2xl transform hover:scale-105 transition-transform duration-300">
                            <div
                                class="w-full h-full flex flex-col items-center justify-center text-white p-6 text-center">
                                <i class="fas fa-book text-5xl mb-4"></i>
                                <p class="font-bold text-sm leading-tight">Perpustakaan Digital</p>
                            </div>
                        </div>

                        <!-- Floating Elements -->
                        <div
                            class="absolute top-10 right-20 w-16 h-16 bg-yellow-400 rounded-full opacity-20 animate-float">
                        </div>
                        <div class="absolute bottom-20 right-10 w-12 h-12 bg-pink-400 rounded-full opacity-20 animate-float"
                            style="animation-delay: 1s;"></div>
                    </div>

                    <!-- Glow Effect -->
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-purple-500/20 to-transparent rounded-full blur-3xl">
                    </div>
                </div>
            </div>
        </div>

        <!-- Scroll Down Indicator -->
        <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 animate-bounce">
            <div class="flex flex-col items-center space-y-2">
                <p class="text-white/70 text-sm font-semibold">Scroll untuk melanjutkan</p>
                <svg class="w-6 h-6 text-white/70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                </svg>
            </div>
        </div>
    </div>
</section>

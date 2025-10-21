<!-- Sidebar Desktop -->
<div class="w-64 bg-blue-800 text-white p-4 hidden md:block md:flex md:flex-col md:h-screen">
    <div class="text-2xl font-bold mb-8 mt-4 flex items-center justify-center">
        <i class="fas fa-book mr-2"></i>
        <span>Perpustakaan</span>
    </div>

    <!-- Scrollable Navigation -->
    <div class="flex-1 overflow-y-auto">
        <nav class="space-y-6">
            <!-- Dashboard -->
            <div>
                <h3 class="text-xs font-semibold text-blue-300 uppercase tracking-wider mb-2">Dashboard</h3>
                <a href="{{ route('dashboard') }}"
                    class="flex items-center p-3 rounded-lg mb-2 transition-all hover:bg-blue-700 {{ request()->routeIs('dashboard') ? 'bg-blue-700' : '' }}">
                    <i class="fas fa-home mr-3"></i>
                    <span>Overview</span>
                </a>
            </div>

            <!-- Manajemen Koleksi -->
            <div>
                <h3 class="text-xs font-semibold text-blue-300 uppercase tracking-wider mb-2">Koleksi</h3>
                <div class="space-y-1">
                    <a href="{{ route('bukus.index') }}"
                        class="flex items-center p-3 rounded-lg transition-all hover:bg-blue-700 {{ request()->routeIs('bukus.*') ? 'bg-blue-700' : '' }}">
                        <i class="fas fa-book mr-3"></i>
                        <span>Buku</span>
                    </a>
                    <a href="{{ route('kategoris.index') }}"
                        class="flex items-center p-3 rounded-lg transition-all hover:bg-blue-700 {{ request()->routeIs('kategoris.*') ? 'bg-blue-700' : '' }}">
                        <i class="fas fa-tags mr-3"></i>
                        <span>Kategori</span>
                    </a>
                </div>
            </div>

            <!-- Manajemen Pengguna -->
            <div>
                <h3 class="text-xs font-semibold text-blue-300 uppercase tracking-wider mb-2">Pengguna</h3>
                <div class="space-y-1">
                    @if (Auth::user()->hasRole('Admin'))
                        <a href="{{ route('members.index') }}"
                            class="flex items-center p-3 rounded-lg transition-all hover:bg-blue-700 {{ request()->routeIs('members.*') ? 'bg-blue-700' : '' }}">
                            <i class="fas fa-users mr-3"></i>
                            <span>Member</span>
                        </a>
                    @else
                        <a href="{{ route('my-borrowings') }}"
                            class="flex items-center p-3 rounded-lg transition-all hover:bg-blue-700 {{ request()->routeIs('my-borrowings') ? 'bg-blue-700' : '' }}">
                            <i class="fas fa-history mr-3"></i>
                            <span>Peminjaman Saya</span>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Transaksi -->
            @if (Auth::user()->hasRole('Admin'))
                <div>
                    <h3 class="text-xs font-semibold text-blue-300 uppercase tracking-wider mb-2">Transaksi</h3>
                    <div class="space-y-1">
                        <a href="{{ route('peminjamans.index') }}"
                            class="flex items-center p-3 rounded-lg transition-all hover:bg-blue-700 {{ request()->routeIs('peminjamans.*') ? 'bg-blue-700' : '' }}">
                            <i class="fas fa-handshake mr-3"></i>
                            <span>Peminjaman</span>
                        </a>
                        <a href="{{ route('dendas.index') }}"
                            class="flex items-center p-3 rounded-lg transition-all hover:bg-blue-700 {{ request()->routeIs('dendas.*') ? 'bg-blue-700' : '' }}">
                            <i class="fas fa-money-bill-wave mr-3"></i>
                            <span>Denda</span>
                        </a>
                    </div>
                </div>
            @endif

            <!-- Lainnya -->
            <div>
                <h3 class="text-xs font-semibold text-blue-300 uppercase tracking-wider mb-2">Lainnya</h3>
                <div class="space-y-1">
                    <a href="{{ route('todos.index') }}"
                        class="flex items-center p-3 rounded-lg transition-all hover:bg-blue-700 {{ request()->routeIs('todos.*') ? 'bg-blue-700' : '' }}">
                        <i class="fas fa-list mr-3"></i>
                        <span>Todos</span>
                    </a>
                    <a href="{{ route('profile.edit') }}"
                        class="flex items-center p-3 rounded-lg transition-all hover:bg-blue-700 {{ request()->routeIs('profile.*') ? 'bg-blue-700' : '' }}">
                        <i class="fas fa-user mr-3"></i>
                        <span>Profile</span>
                    </a>
                    <a href="{{ route('settings.index') }}"
                        class="flex items-center p-3 rounded-lg transition-all hover:bg-blue-700 {{ request()->routeIs('settings.*') ? 'bg-blue-700' : '' }}">
                        <i class="fas fa-cog mr-3"></i>
                        <span>Settings</span>
                    </a>
                </div>
            </div>
        </nav>
    </div>

    <!-- User Info & Logout (Fixed at bottom) -->
    <div class="mt-8 pt-8 border-t border-blue-700">
        <div class="flex items-center mb-4">
            <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center">
                <span class="font-bold">{{ substr(Auth::user()->name, 0, 1) }}</span>
            </div>
            <div class="ml-3">
                <p class="font-medium">{{ Auth::user()->name }}</p>
                <p class="text-xs text-blue-300">{{ Auth::user()->email }}</p>
            </div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                class="flex items-center p-3 rounded-lg transition-all hover:bg-blue-700 w-full text-left">
                <i class="fas fa-sign-out-alt mr-3"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</div>

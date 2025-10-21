<!-- Dashboard Index View -->
<x-layout.dashboard title="Dashboard">
    <div class="space-y-6">
        <!-- Welcome -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-lg shadow-lg p-8 text-white">
            <h1 class="text-3xl font-bold mb-2">Selamat Datang, {{ auth()->user()->name }}! 👋</h1>
            <p class="text-blue-100">{{ now()->format('l, d F Y H:i') }}</p>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Total Buku -->
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500 hover:shadow-lg transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Total Buku</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2">{{ $statistics['total_books'] ?? 0 }}</p>
                        <p class="text-blue-600 text-xs mt-2">
                            <i class="fas fa-book mr-1"></i>
                            {{ $statistics['available_books'] ?? 0 }} tersedia
                        </p>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-book text-blue-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <!-- Total Member -->
            <div
                class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500 hover:shadow-lg transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Total Member</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2">{{ $statistics['total_members'] ?? 0 }}</p>
                        <p class="text-green-600 text-xs mt-2">
                            <i class="fas fa-user mr-1"></i>
                            {{ $statistics['active_members'] ?? 0 }} aktif
                        </p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-users text-green-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <!-- Peminjaman Aktif -->
            <div
                class="bg-white rounded-lg shadow-md p-6 border-l-4 border-orange-500 hover:shadow-lg transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Peminjaman Aktif</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2">{{ $statistics['active_loans'] ?? 0 }}</p>
                        <p class="text-orange-600 text-xs mt-2">
                            <i class="fas fa-hourglass-half mr-1"></i>
                            {{ $statistics['overdue_loans'] ?? 0 }} terlambat
                        </p>
                    </div>
                    <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-exchange-alt text-orange-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <!-- Denda Belum Lunas -->
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500 hover:shadow-lg transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Denda Belum Lunas</p>
                        <p class="text-2xl font-bold text-red-600 mt-2">Rp
                            {{ number_format($statistics['total_penalties'] ?? 0, 0, ',', '.') }}</p>
                        <p class="text-red-600 text-xs mt-2">
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                            {{ $statistics['unpaid_penalties_count'] ?? 0 }} kasus
                        </p>
                    </div>
                    <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-coins text-red-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alerts & Content -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Stock Alert -->
                @if (!empty($statistics['low_stock_books']) && $statistics['low_stock_books'] > 0)
                    <div class="bg-yellow-50 border-l-4 border-yellow-400 rounded-lg p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation text-yellow-600 text-xl"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-yellow-800">
                                    ⚠️ Stok Buku Terbatas
                                </p>
                                <div class="mt-2 text-sm text-yellow-700">
                                    <ul class="list-disc list-inside space-y-1">
                                        @foreach ($statistics['low_stock_books'] as $book)
                                            <li>{{ $book['judul'] }} - {{ $book['stok_tersedia'] }} tersisa</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Overdue Alert -->
                @if (!empty($statistics['overdue_loans']) && $statistics['overdue_loans'] > 0)
                    <div class="bg-red-50 border-l-4 border-red-400 rounded-lg p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-clock text-red-600 text-xl"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-red-800">
                                    🔴 Peminjaman Terlambat
                                </p>
                                <p class="mt-2 text-sm text-red-700">
                                    {{ $statistics['overdue_loans'] }} peminjaman telah melampaui batas waktu
                                    pengembalian.
                                </p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Recent Activity -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">📌 Aktivitas Terbaru</h2>
                    <div class="space-y-3">
                        @if (!empty($statistics['recent_loans']) && count($statistics['recent_loans']) > 0)
                            @foreach ($statistics['recent_loans'] as $loan)
                                <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                                    <div
                                        class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600">
                                        <i class="fas fa-book"></i>
                                    </div>
                                    <div class="ml-3 flex-1">
                                        <p class="text-sm font-medium text-gray-900">
                                            {{ $loan['member_name'] }} meminjam "{{ $loan['buku_title'] }}"
                                        </p>
                                        <p class="text-xs text-gray-600">{{ $loan['created_at'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p class="text-gray-600 text-center py-4">Tidak ada aktivitas terbaru</p>
                        @endif
                    </div>
                </div>

                <!-- Charts Section -->
                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
                    <!-- Loan Chart - Full Width -->
                    <div class="xl:col-span-2">
                        <x-chart.bar-chart title="📊 Peminjaman Per Bulan" :data="$loanChartData" />
                    </div>

                    <!-- Book Status Chart -->
                    <div>
                        <x-chart.chart type="doughnut" title="📚 Status Buku" :data="$bookStatusChartData" :options="[
                            'responsive' => true,
                            'maintainAspectRatio' => false,
                            'plugins' => [
                                'legend' => [
                                    'position' => 'bottom',
                                    'labels' => [
                                        'padding' => 20,
                                        'usePointStyle' => true,
                                    ],
                                ],
                            ],
                        ]"
                            height="300px" />
                    </div>
                </div>

                <!-- Penalty Chart - Full Width -->
                <div class="mb-6">
                    <x-chart.progress-chart title="💰 Denda Per Bulan" :data="$penaltyChartData" />
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Quick Links -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">⚡ Akses Cepat</h3>
                    <div class="space-y-2">
                        <a href="{{ route('bukus.index') }}"
                            class="block w-full px-4 py-2 text-center rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition">
                            <i class="fas fa-book mr-2"></i>Kelola Buku
                        </a>
                        <a href="{{ route('kategoris.index') }}"
                            class="block w-full px-4 py-2 text-center rounded-lg bg-purple-50 text-purple-600 hover:bg-purple-100 transition">
                            <i class="fas fa-tags mr-2"></i>Kategori
                        </a>
                        <a href="{{ route('members.index') }}"
                            class="block w-full px-4 py-2 text-center rounded-lg bg-green-50 text-green-600 hover:bg-green-100 transition">
                            <i class="fas fa-users mr-2"></i>Member
                        </a>
                        <a href="{{ route('peminjamans.index') }}"
                            class="block w-full px-4 py-2 text-center rounded-lg bg-orange-50 text-orange-600 hover:bg-orange-100 transition">
                            <i class="fas fa-exchange-alt mr-2"></i>Peminjaman
                        </a>
                        <a href="{{ route('dendas.index') }}"
                            class="block w-full px-4 py-2 text-center rounded-lg bg-red-50 text-red-600 hover:bg-red-100 transition">
                            <i class="fas fa-coins mr-2"></i>Denda
                        </a>
                    </div>
                </div>

                <!-- System Info -->
                <div class="bg-gradient-to-br from-gray-100 to-gray-50 rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">ℹ️ Informasi Sistem</h3>
                    <div class="space-y-2 text-sm">
                        <p class="text-gray-700">
                            <span class="font-medium">Laravel:</span>
                            <span>v12</span>
                        </p>
                        <p class="text-gray-700">
                            <span class="font-medium">PHP:</span>
                            <span>{{ phpversion() }}</span>
                        </p>
                        <p class="text-gray-700">
                            <span class="font-medium">User:</span>
                            <span>{{ auth()->user()->name }}</span>
                        </p>
                        <p class="text-gray-700">
                            <span class="font-medium">Role:</span>
                            <span>
                                @foreach (auth()->user()->getRoleNames() as $role)
                                    <span
                                        class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">{{ $role }}</span>
                                @endforeach
                            </span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout.dashboard>

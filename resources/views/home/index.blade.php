<!-- Home Index Page -->
<x-layout.home title="Beranda - Perpustakaan Digital">
    <!-- Hero Section -->
    <x-home.hero />

    <!-- Tentang Kami Section -->
    <x-home.tentang />

    <!-- Daftar Buku Section -->
    <x-home.daftar-buku :recentBooks="$recentBooks ?? collect()" />

    <!-- Kontak Section -->
    <x-home.kontak />
</x-layout.home>

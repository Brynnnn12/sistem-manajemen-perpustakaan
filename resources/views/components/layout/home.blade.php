<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Perpustakaan Digital' }} - Sistem Manajemen Perpustakaan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-white font-sans text-gray-900">
    <!-- Navbar -->
    <x-home.navbar />

    <!-- Main Content -->
    <main>
        {{ $slot }}
    </main>

    <!-- Footer -->
    <x-home.footer />

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    <script>
        /**
         * Borrow book directly from home/books page via AJAX
         */
        function borrowBook(bukuId, judulBuku) {
            // Show confirmation
            if (!confirm(`Apakah Anda yakin ingin meminjam "${judulBuku}"?\n\nBuku akan dikembalikan dalam 7 hari.`)) {
                return;
            }

            // Show loading
            const button = event.target.closest('button');
            const originalText = button.innerHTML;
            button.disabled = true;
            button.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i>Memproses...';

            // Make AJAX request
            fetch(`{{ url('/borrow-book') }}/${bukuId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                })
                .then(response => response.json())
                .then(data => {
                    button.disabled = false;

                    if (data.success) {
                        // Show success message
                        showAlert('success', 'Berhasil!', data.message);

                        // Reload page after 2 seconds
                        setTimeout(() => {
                            location.reload();
                        }, 2000);
                    } else {
                        // Show error message
                        showAlert('error', 'Gagal', data.message);
                        button.innerHTML = originalText;
                    }
                })
                .catch(error => {
                    button.disabled = false;
                    button.innerHTML = originalText;
                    console.error('Error:', error);
                    showAlert('error', 'Error', 'Terjadi kesalahan. Silakan coba lagi.');
                });
        }

        /**
         * Show alert/toast notification
         */
        function showAlert(type, title, message) {
            // Create alert element
            const alertDiv = document.createElement('div');
            alertDiv.className = `fixed top-4 right-4 p-4 rounded-lg shadow-lg text-white z-50 animate-slide-down ${
                type === 'success' ? 'bg-green-500' : 'bg-red-500'
            }`;
            alertDiv.innerHTML = `
                <div class="font-bold">${title}</div>
                <div class="text-sm">${message}</div>
            `;

            document.body.appendChild(alertDiv);

            // Remove after 5 seconds
            setTimeout(() => {
                alertDiv.remove();
            }, 5000);
        }
    </script>
</body>

</html>

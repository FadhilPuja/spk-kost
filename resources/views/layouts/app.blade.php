<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SPK Kost Surabaya')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between py-4">
                <div class="text-xl font-bold">
                    <i class="fas fa-home mr-2"></i>SPK Kost Surabaya
                </div>
                <div class="space-x-4">
                    <a href="{{ route('kost.rekomendasi') }}" class="hover:text-blue-200 transition">
                        <i class="fas fa-star mr-1"></i>Rekomendasi
                    </a>
                    <a href="{{ route('kost.index') }}" class="hover:text-blue-200 transition">
                        <i class="fas fa-list mr-1"></i>Data Kost
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <main class="container mx-auto px-4 py-8">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-12 py-6">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; 2024 SPK Kost Surabaya. Sistem Pendukung Keputusan Metode SAW</p>
        </div>
    </footer>
</body>
</html>

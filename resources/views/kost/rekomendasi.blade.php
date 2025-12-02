@extends('layouts.app')

@section('title', 'Rekomendasi Kost')

@section('content')
<div class="bg-white rounded-lg shadow-lg p-6 mb-6">
    <h1 class="text-3xl font-bold text-gray-800 mb-4">
        <i class="fas fa-star text-yellow-500 mr-2"></i>
        Sistem Rekomendasi Kost Surabaya
    </h1>
    <p class="text-gray-600 mb-6">Menggunakan metode SAW (Simple Additive Weighting) untuk memberikan rekomendasi terbaik sesuai preferensi Anda</p>

    <!-- Form Bobot Kriteria -->
    <form method="GET" action="{{ route('kost.rekomendasi') }}" class="bg-blue-50 p-6 rounded-lg">
        <h2 class="text-xl font-semibold mb-4 text-blue-800">Atur Bobot Kriteria (%)</h2>
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium mb-2">
                    <i class="fas fa-dollar-sign text-green-600"></i> Harga
                </label>
                <input type="number" name="bobot_harga" value="{{ $bobot['harga'] }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                       min="0" max="100">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2">
                    <i class="fas fa-map-marker-alt text-red-600"></i> Lokasi
                </label>
                <input type="number" name="bobot_lokasi" value="{{ $bobot['lokasi'] }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                       min="0" max="100">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2">
                    <i class="fas fa-wifi text-blue-600"></i> Fasilitas
                </label>
                <input type="number" name="bobot_fasilitas" value="{{ $bobot['fasilitas'] }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                       min="0" max="100">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2">
                    <i class="fas fa-shield-alt text-purple-600"></i> Keamanan
                </label>
                <input type="number" name="bobot_keamanan" value="{{ $bobot['keamanan'] }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                       min="0" max="100">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2">
                    <i class="fas fa-broom text-orange-600"></i> Kebersihan
                </label>
                <input type="number" name="bobot_kebersihan" value="{{ $bobot['kebersihan'] }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                       min="0" max="100">
            </div>
        </div>
        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
            <i class="fas fa-calculator mr-2"></i>Hitung Rekomendasi
        </button>
    </form>
</div>

<!-- Hasil Rekomendasi -->
@if(isset($hasil) && count($hasil) > 0)
<div class="bg-white rounded-lg shadow-lg p-6">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">
        <i class="fas fa-trophy text-yellow-500 mr-2"></i>
        Hasil Rekomendasi
    </h2>

    <div class="space-y-4">
        @foreach($hasil as $index => $item)
        <div class="border-l-4 @if($index == 0) border-yellow-500 bg-yellow-50 @elseif($index == 1) border-gray-400 bg-gray-50 @elseif($index == 2) border-orange-600 bg-orange-50 @else border-blue-500 bg-white @endif rounded-lg p-6 shadow hover:shadow-lg transition">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <div class="flex items-center mb-2">
                        <span class="text-2xl font-bold mr-3 @if($index == 0) text-yellow-600 @elseif($index == 1) text-gray-600 @elseif($index == 2) text-orange-600 @else text-blue-600 @endif">
                            #{{ $index + 1 }}
                        </span>
                        <h3 class="text-xl font-bold text-gray-800">{{ $item['kost']->nama }}</h3>
                        @if($index == 0)
                        <span class="ml-3 bg-yellow-500 text-white text-xs px-3 py-1 rounded-full font-semibold">
                            <i class="fas fa-trophy mr-1"></i>TERBAIK
                        </span>
                        @endif
                    </div>

                    <p class="text-gray-600 mb-3">
                        <i class="fas fa-map-marker-alt mr-2"></i>{{ $item['kost']->alamat }}
                    </p>

                    <p class="text-2xl font-bold text-green-600 mb-3">
                        Rp {{ number_format($item['kost']->harga, 0, ',', '.') }}/bulan
                    </p>

                    @if($item['kost']->deskripsi)
                    <p class="text-gray-700 mb-4">{{ $item['kost']->deskripsi }}</p>
                    @endif

                    <!-- Nilai Kriteria -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-4">
                        <div class="bg-white p-3 rounded border">
                            <div class="text-xs text-gray-500">Lokasi</div>
                            <div class="text-lg font-bold text-red-600">{{ $item['kost']->nilai_lokasi }}/10</div>
                        </div>
                        <div class="bg-white p-3 rounded border">
                            <div class="text-xs text-gray-500">Fasilitas</div>
                            <div class="text-lg font-bold text-blue-600">{{ $item['kost']->nilai_fasilitas }}/10</div>
                        </div>
                        <div class="bg-white p-3 rounded border">
                            <div class="text-xs text-gray-500">Keamanan</div>
                            <div class="text-lg font-bold text-purple-600">{{ $item['kost']->nilai_keamanan }}/10</div>
                        </div>
                        <div class="bg-white p-3 rounded border">
                            <div class="text-xs text-gray-500">Kebersihan</div>
                            <div class="text-lg font-bold text-orange-600">{{ $item['kost']->nilai_kebersihan }}/10</div>
                        </div>
                    </div>
                </div>

                <!-- Skor Akhir -->
                <div class="ml-6 text-center">
                    <div class="bg-gradient-to-br from-blue-500 to-purple-600 text-white rounded-lg p-4 w-32">
                        <div class="text-sm mb-1">Skor SAW</div>
                        <div class="text-3xl font-bold">{{ $item['skor'] }}</div>
                        <div class="text-xs mt-1">dari 100</div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@else
<div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">
    <i class="fas fa-exclamation-triangle mr-2"></i>
    Belum ada data kost. Silakan tambahkan data terlebih dahulu.
</div>
@endif

@endsection

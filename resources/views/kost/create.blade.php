@extends('layouts.app')

@section('title', 'Tambah Kost')

@section('content')
<div class="bg-white rounded-lg shadow-lg p-6">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">
        <i class="fas fa-plus-circle mr-2"></i>Tambah Data Kost
    </h1>

    <form action="{{ route('kost.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Nama Kost -->
            <div>
                <label class="block text-sm font-medium mb-2">Nama Kost <span class="text-red-500">*</span></label>
                <input type="text" name="nama" value="{{ old('nama') }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('nama') border-red-500 @enderror"
                       placeholder="Contoh: Kost Pakuwon City" required>
                @error('nama')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Harga -->
            <div>
                <label class="block text-sm font-medium mb-2">Harga per Bulan <span class="text-red-500">*</span></label>
                <input type="number" name="harga" value="{{ old('harga') }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('harga') border-red-500 @enderror"
                       placeholder="Contoh: 1000000" required>
                @error('harga')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Alamat -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Alamat <span class="text-red-500">*</span></label>
                <textarea name="alamat" rows="2"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('alamat') border-red-500 @enderror"
                          placeholder="Contoh: Jl. Raya Darmo No. 123, Surabaya" required>{{ old('alamat') }}</textarea>
                @error('alamat')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Nilai Lokasi -->
            <div>
                <label class="block text-sm font-medium mb-2">
                    <i class="fas fa-map-marker-alt text-red-600"></i> Nilai Lokasi (1-10) <span class="text-red-500">*</span>
                </label>
                <input type="number" name="nilai_lokasi" value="{{ old('nilai_lokasi') }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('nilai_lokasi') border-red-500 @enderror"
                       min="1" max="10" required>
                @error('nilai_lokasi')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Nilai Fasilitas -->
            <div>
                <label class="block text-sm font-medium mb-2">
                    <i class="fas fa-wifi text-blue-600"></i> Nilai Fasilitas (1-10) <span class="text-red-500">*</span>
                </label>
                <input type="number" name="nilai_fasilitas" value="{{ old('nilai_fasilitas') }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('nilai_fasilitas') border-red-500 @enderror"
                       min="1" max="10" required>
                @error('nilai_fasilitas')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Nilai Keamanan -->
            <div>
                <label class="block text-sm font-medium mb-2">
                    <i class="fas fa-shield-alt text-purple-600"></i> Nilai Keamanan (1-10) <span class="text-red-500">*</span>
                </label>
                <input type="number" name="nilai_keamanan" value="{{ old('nilai_keamanan') }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('nilai_keamanan') border-red-500 @enderror"
                       min="1" max="10" required>
                @error('nilai_keamanan')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Nilai Kebersihan -->
            <div>
                <label class="block text-sm font-medium mb-2">
                    <i class="fas fa-broom text-orange-600"></i> Nilai Kebersihan (1-10) <span class="text-red-500">*</span>
                </label>
                <input type="number" name="nilai_kebersihan" value="{{ old('nilai_kebersihan') }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('nilai_kebersihan') border-red-500 @enderror"
                       min="1" max="10" required>
                @error('nilai_kebersihan')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Deskripsi -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Deskripsi</label>
                <textarea name="deskripsi" rows="3"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('deskripsi') border-red-500 @enderror"
                          placeholder="Deskripsi kost (opsional)">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Foto -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Foto Kost</label>
                <input type="file" name="foto" accept="image/*"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('foto') border-red-500 @enderror">
                <p class="text-sm text-gray-500 mt-1">Format: JPG, PNG (Max: 2MB)</p>
                @error('foto')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="flex justify-end space-x-3 mt-6">
            <a href="{{ route('kost.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition">
                <i class="fas fa-times mr-2"></i>Batal
            </a>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-save mr-2"></i>Simpan
            </button>
        </div>
    </form>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Data Kost')

@section('content')
<div class="bg-white rounded-lg shadow-lg p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            <i class="fas fa-list mr-2"></i>Data Kost
        </h1>
        <a href="{{ route('kost.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
            <i class="fas fa-plus mr-2"></i>Tambah Kost
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border p-3 text-left">No</th>
                    <th class="border p-3 text-left">Nama Kost</th>
                    <th class="border p-3 text-left">Alamat</th>
                    <th class="border p-3 text-right">Harga</th>
                    <th class="border p-3 text-center">Lokasi</th>
                    <th class="border p-3 text-center">Fasilitas</th>
                    <th class="border p-3 text-center">Keamanan</th>
                    <th class="border p-3 text-center">Kebersihan</th>
                    <th class="border p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kosts as $index => $kost)
                <tr class="hover:bg-gray-50">
                    <td class="border p-3">{{ $index + 1 }}</td>
                    <td class="border p-3 font-semibold">{{ $kost->nama }}</td>
                    <td class="border p-3">{{ $kost->alamat }}</td>
                    <td class="border p-3 text-right font-semibold text-green-600">
                        Rp {{ number_format($kost->harga, 0, ',', '.') }}
                    </td>
                    <td class="border p-3 text-center">
                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded">{{ $kost->nilai_lokasi }}</span>
                    </td>
                    <td class="border p-3 text-center">
                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded">{{ $kost->nilai_fasilitas }}</span>
                    </td>
                    <td class="border p-3 text-center">
                        <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded">{{ $kost->nilai_keamanan }}</span>
                    </td>
                    <td class="border p-3 text-center">
                        <span class="bg-orange-100 text-orange-800 px-2 py-1 rounded">{{ $kost->nilai_kebersihan }}</span>
                    </td>
                    <td class="border p-3 text-center">
                        <div class="flex justify-center space-x-2">
                            <a href="{{ route('kost.edit', $kost->id) }}"
                               class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 transition">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('kost.destroy', $kost->id) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="border p-6 text-center text-gray-500">
                        Belum ada data kost. <a href="{{ route('kost.create') }}" class="text-blue-600 hover:underline">Tambah data</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

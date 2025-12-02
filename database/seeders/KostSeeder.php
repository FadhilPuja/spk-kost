<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kost;

class KostSeeder extends Seeder
{
    public function run()
    {
        $kosts = [
            [
                'nama' => 'Kost Pakuwon City',
                'alamat' => 'Pakuwon City, Surabaya Barat',
                'harga' => 1500000,
                'nilai_lokasi' => 9,
                'nilai_fasilitas' => 9,
                'nilai_keamanan' => 9,
                'nilai_kebersihan' => 8,
                'deskripsi' => 'Kost mewah di area Pakuwon dengan fasilitas lengkap'
            ],
            [
                'nama' => 'Kost Rungkut Permai',
                'alamat' => 'Rungkut, Surabaya Timur',
                'harga' => 800000,
                'nilai_lokasi' => 8,
                'nilai_fasilitas' => 7,
                'nilai_keamanan' => 8,
                'nilai_kebersihan' => 8,
                'deskripsi' => 'Kost nyaman dekat dengan kampus dan pusat perbelanjaan'
            ],
            [
                'nama' => 'Kost Keputih',
                'alamat' => 'Keputih, Sukolilo',
                'harga' => 600000,
                'nilai_lokasi' => 9,
                'nilai_fasilitas' => 6,
                'nilai_keamanan' => 7,
                'nilai_kebersihan' => 7,
                'deskripsi' => 'Kost strategis dekat ITS dan Unair'
            ],
            [
                'nama' => 'Kost Dharmahusada',
                'alamat' => 'Dharmahusada, Surabaya Timur',
                'harga' => 1200000,
                'nilai_lokasi' => 9,
                'nilai_fasilitas' => 8,
                'nilai_keamanan' => 9,
                'nilai_kebersihan' => 9,
                'deskripsi' => 'Kost eksklusif dengan keamanan 24 jam'
            ],
            [
                'nama' => 'Kost Gubeng',
                'alamat' => 'Gubeng, Surabaya Pusat',
                'harga' => 1000000,
                'nilai_lokasi' => 10,
                'nilai_fasilitas' => 7,
                'nilai_keamanan' => 8,
                'nilai_kebersihan' => 8,
                'deskripsi' => 'Kost di pusat kota, akses kemana-mana mudah'
            ],
            [
                'nama' => 'Kost Tenggilis',
                'alamat' => 'Tenggilis, Surabaya Selatan',
                'harga' => 700000,
                'nilai_lokasi' => 7,
                'nilai_fasilitas' => 6,
                'nilai_keamanan' => 7,
                'nilai_kebersihan' => 7,
                'deskripsi' => 'Kost ekonomis dengan fasilitas standar'
            ]
        ];

        foreach ($kosts as $kost) {
            Kost::create($kost);
        }
    }
}

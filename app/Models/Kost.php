<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kost extends Model
{
    use HasFactory;

    protected $table = 'kost';

    protected $fillable = [
        'nama',
        'alamat',
        'harga',
        'nilai_lokasi',
        'nilai_fasilitas',
        'nilai_keamanan',
        'nilai_kebersihan',
        'deskripsi',
        'foto'
    ];
}

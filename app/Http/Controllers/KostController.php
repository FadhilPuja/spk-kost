<?php

namespace App\Http\Controllers;

use App\Models\Kost;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class KostController extends Controller
{
    public function index()
    {
        $kosts = Kost::all();
        return view('kost.index', compact('kosts'));
    }

    public function rekomendasi(Request $request)
    {
        // Default bobot kriteria (dalam persen)
        $bobot = [
            'harga' => $request->input('bobot_harga', 30),
            'lokasi' => $request->input('bobot_lokasi', 25),
            'fasilitas' => $request->input('bobot_fasilitas', 20),
            'keamanan' => $request->input('bobot_keamanan', 15),
            'kebersihan' => $request->input('bobot_kebersihan', 10),
        ];

        $kosts = Kost::all();

        if ($kosts->isEmpty()) {
            return view('kost.rekomendasi', ['hasil' => [], 'bobot' => $bobot]);
        }

        // Normalisasi (Metode SAW)
        $maxHarga = $kosts->max('harga');
        $minHarga = $kosts->min('harga');
        $maxLokasi = $kosts->max('nilai_lokasi');
        $maxFasilitas = $kosts->max('nilai_fasilitas');
        $maxKeamanan = $kosts->max('nilai_keamanan');
        $maxKebersihan = $kosts->max('nilai_kebersihan');

        $hasil = [];

        foreach ($kosts as $kost) {
            // Normalisasi (harga adalah cost, lainnya benefit)
            $normHarga = $minHarga / $kost->harga;
            $normLokasi = $kost->nilai_lokasi / $maxLokasi;
            $normFasilitas = $kost->nilai_fasilitas / $maxFasilitas;
            $normKeamanan = $kost->nilai_keamanan / $maxKeamanan;
            $normKebersihan = $kost->nilai_kebersihan / $maxKebersihan;

            // Hitung skor SAW
            $totalBobot = array_sum($bobot);
            $skor = (
                ($normHarga * $bobot['harga']) +
                ($normLokasi * $bobot['lokasi']) +
                ($normFasilitas * $bobot['fasilitas']) +
                ($normKeamanan * $bobot['keamanan']) +
                ($normKebersihan * $bobot['kebersihan'])
            ) / $totalBobot * 100;

            $hasil[] = [
                'kost' => $kost,
                'skor' => round($skor, 2),
                'normalisasi' => [
                    'harga' => round($normHarga, 4),
                    'lokasi' => round($normLokasi, 4),
                    'fasilitas' => round($normFasilitas, 4),
                    'keamanan' => round($normKeamanan, 4),
                    'kebersihan' => round($normKebersihan, 4),
                ]
            ];
        }

        // Sort berdasarkan skor tertinggi
        usort($hasil, function($a, $b) {
            return $b['skor'] <=> $a['skor'];
        });

        return view('kost.rekomendasi', compact('hasil', 'bobot'));
    }

    public function create()
    {
        return view('kost.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'harga' => 'required|integer|min:0',
            'nilai_lokasi' => 'required|integer|min:1|max:10',
            'nilai_fasilitas' => 'required|integer|min:1|max:10',
            'nilai_keamanan' => 'required|integer|min:1|max:10',
            'nilai_kebersihan' => 'required|integer|min:1|max:10',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('kost', 'public');
        }

        Kost::create($validated);

        return redirect()->route('kost.index')->with('success', 'Data kost berhasil ditambahkan');
    }

    public function edit($id)
    {
        $kost = Kost::findOrFail($id);
        return view('kost.edit', compact('kost'));
    }

    public function update(Request $request, $id)
    {
        $kost = Kost::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'harga' => 'required|integer|min:0',
            'nilai_lokasi' => 'required|integer|min:1|max:10',
            'nilai_fasilitas' => 'required|integer|min:1|max:10',
            'nilai_keamanan' => 'required|integer|min:1|max:10',
            'nilai_kebersihan' => 'required|integer|min:1|max:10',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($request->hasFile('foto')) {
            if ($kost->foto) {
                Storage::disk('public')->delete($kost->foto);
            }
            $validated['foto'] = $request->file('foto')->store('kost', 'public');
        }

        $kost->update($validated);

        return redirect()->route('kost.index')->with('success', 'Data kost berhasil diupdate');
    }

    public function destroy($id)
    {
        $kost = Kost::findOrFail($id);

        if ($kost->foto) {
            Storage::disk('public')->delete($kost->foto);
        }

        $kost->delete();

        return redirect()->route('kost.index')->with('success', 'Data kost berhasil dihapus');
    }
}

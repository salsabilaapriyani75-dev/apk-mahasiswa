<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\Jurusan;
use App\Models\Prodi;

class HomeController extends Controller
{
   public function index()
    {
        // 1. Hitung total data card seperti biasa
        $jumlahMahasiswa = Mahasiswa::count();
        $jumlahJurusan = Jurusan::count();
        $jumlahProdi = Prodi::count();

        // 2. Ambil data jurusan beserta jumlah mahasiswanya masing-masing
        // Query ini otomatis menghitung relasi 'mahasiswa' yang ada di model Jurusan
        $dataJurusan = Jurusan::withCount('mahasiswa')->get();

        // 3. Pisahkan nama jurusan dan jumlahnya ke dalam array untuk grafik
        $labelJurusan = [];
        $totalMahasiswaPerJurusan = [];

        foreach ($dataJurusan as $jurusan) {
            $labelJurusan[] = $jurusan->nama_jurusan;
            $totalMahasiswaPerJurusan[] = $jurusan->mahasiswa_count;
        }

        // 4. Kirim data grafik ke view menggunakan compact
        return view('admin.dashboard', compact(
            'jumlahMahasiswa',
            'jumlahJurusan',
            'jumlahProdi',
            'labelJurusan',
            'totalMahasiswaPerJurusan'
        ));
    }
    // FUNGSI BARU KHUSUS UNTUK PUBLIK
    public function publik()
    {

    // Mengambil semua data mahasiswa beserta relasi jurusan dan prodi
    $mahasiswa = Mahasiswa::with(['jurusan', 'prodi'])->get();

    // Mengarahkan ke file view publik yang sudah dibuat kemarin
    return view('mahasiswa.dashboard', compact('mahasiswa'));
    }

    // Fungsi modal detail untuk publik (Tetap sama)
    public function show($id)
    {

        $mahasiswa = Mahasiswa::with(['jurusan', 'prodi'])->find($id);

        if (!$mahasiswa) {
        return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

         return response()->json($mahasiswa);
    }
    

}
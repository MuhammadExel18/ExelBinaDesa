<?php

namespace App\Http\Controllers;

use App\Models\Warga;
use App\Models\KategoriPengaduan;
use App\Models\Pengaduan;
use App\Models\TindakLanjut;
use App\Models\PenilaianLayanan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalWarga = Warga::count();
        $totalKategori = KategoriPengaduan::count();
        $totalPengaduan = Pengaduan::count();
        $pengaduanBaru = Pengaduan::where('status', 'Baru')->count();
        $pengaduanProses = Pengaduan::where('status', 'Proses')->count();
        $pengaduanSelesai = Pengaduan::where('status', 'Selesai')->count();
        
        // Tindak Lanjut
        $totalTindakLanjut = TindakLanjut::count();
        $tindakLanjutTerbaru = TindakLanjut::with('pengaduan')
            ->latest()
            ->take(5)
            ->get();
        
        // Penilaian Layanan
        $totalPenilaianLayanan = PenilaianLayanan::count();
        $rataRataRating = PenilaianLayanan::avg('rating');
        $penilaianTerbaru = PenilaianLayanan::with('pengaduan')
            ->latest()
            ->take(5)
            ->get();
        
        $pengaduansTerbaru = Pengaduan::with(['warga', 'kategoriPengaduan'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalWarga',
            'totalKategori',
            'totalPengaduan',
            'pengaduanBaru',
            'pengaduanProses',
            'pengaduanSelesai',
            'totalTindakLanjut',
            'tindakLanjutTerbaru',
            'totalPenilaianLayanan',
            'rataRataRating',
            'penilaianTerbaru',
            'pengaduansTerbaru'
        ));
    }
}
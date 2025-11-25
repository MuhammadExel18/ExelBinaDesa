<?php

namespace App\Http\Controllers;

use App\Models\Warga;
use App\Models\KategoriPengaduan;
use App\Models\Pengaduan;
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
            'pengaduansTerbaru'
        ));
    }
}
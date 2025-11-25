<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\Warga;
use App\Models\KategoriPengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class PengaduanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pengaduans = Pengaduan::with(['warga', 'kategoriPengaduan'])
            ->latest()
            ->paginate(10);
        return view('pengaduan.index', compact('pengaduans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $wargas = Warga::orderBy('nama')->get();
        $kategoris = KategoriPengaduan::orderBy('nama')->get();
        return view('pengaduan.create', compact('wargas', 'kategoris'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'warga_id' => 'required|exists:wargas,warga_id',
            'kategori_id' => 'required|exists:kategori_pengaduans,kategori_id',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'status' => 'required|in:Baru,Proses,Selesai,Ditolak',
            'lampiran_bukti' => 'nullable|string|max:255',
        ], [
            'warga_id.required' => 'Warga wajib dipilih.',
            'warga_id.exists' => 'Warga tidak ditemukan.',
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kategori_id.exists' => 'Kategori tidak ditemukan.',
            'judul.required' => 'Judul wajib diisi.',
            'deskripsi.required' => 'Deskripsi wajib diisi.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $nomorTiket = 'TKT-' . date('Ymd') . '-' . strtoupper(Str::random(6));
            
            $data = $request->all();
            $data['nomor_tiket'] = $nomorTiket;
            
            Pengaduan::create($data);
            return redirect()->route('pengaduan.index')
                ->with('success', 'Pengaduan berhasil ditambahkan dengan nomor tiket: ' . $nomorTiket);
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pengaduan = Pengaduan::with(['warga', 'kategoriPengaduan'])->findOrFail($id);
        return view('pengaduan.show', compact('pengaduan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        $wargas = Warga::orderBy('nama')->get();
        $kategoris = KategoriPengaduan::orderBy('nama')->get();
        return view('pengaduan.edit', compact('pengaduan', 'wargas', 'kategoris'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'warga_id' => 'required|exists:wargas,warga_id',
            'kategori_id' => 'required|exists:kategori_pengaduans,kategori_id',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'status' => 'required|in:Baru,Proses,Selesai,Ditolak',
            'lampiran_bukti' => 'nullable|string|max:255',
        ], [
            'warga_id.required' => 'Warga wajib dipilih.',
            'warga_id.exists' => 'Warga tidak ditemukan.',
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kategori_id.exists' => 'Kategori tidak ditemukan.',
            'judul.required' => 'Judul wajib diisi.',
            'deskripsi.required' => 'Deskripsi wajib diisi.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $pengaduan->update($request->all());
            return redirect()->route('pengaduan.index')
                ->with('success', 'Pengaduan berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $pengaduan = Pengaduan::findOrFail($id);
            $pengaduan->delete();
            return redirect()->route('pengaduan.index')
                ->with('success', 'Pengaduan berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
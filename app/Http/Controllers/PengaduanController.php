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
            'lampiran_bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
        ], [
            'warga_id.required' => 'Warga wajib dipilih.',
            'warga_id.exists' => 'Warga tidak ditemukan.',
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kategori_id.exists' => 'Kategori tidak ditemukan.',
            'judul.required' => 'Judul wajib diisi.',
            'deskripsi.required' => 'Deskripsi wajib diisi.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
            'lampiran_bukti.file' => 'Lampiran bukti harus berupa file.',
            'lampiran_bukti.mimes' => 'Format file yang diperbolehkan: jpg, jpeg, png, pdf, doc, docx.',
            'lampiran_bukti.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $nomorTiket = 'TKT-' . date('Ymd') . '-' . strtoupper(Str::random(6));
            
            $data = $request->except(['lampiran_bukti']);
            $data['nomor_tiket'] = $nomorTiket;
            
            // Handle file upload
            if ($request->hasFile('lampiran_bukti')) {
                $file = $request->file('lampiran_bukti');
                $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('lampiran_bukti'), $fileName);
                $data['lampiran_bukti'] = $fileName;
            }
            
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
            'lampiran_bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
        ], [
            'warga_id.required' => 'Warga wajib dipilih.',
            'warga_id.exists' => 'Warga tidak ditemukan.',
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kategori_id.exists' => 'Kategori tidak ditemukan.',
            'judul.required' => 'Judul wajib diisi.',
            'deskripsi.required' => 'Deskripsi wajib diisi.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
            'lampiran_bukti.file' => 'Lampiran bukti harus berupa file.',
            'lampiran_bukti.mimes' => 'Format file yang diperbolehkan: jpg, jpeg, png, pdf, doc, docx.',
            'lampiran_bukti.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $data = $request->except(['lampiran_bukti']);
            
            // Handle file upload
            if ($request->hasFile('lampiran_bukti')) {
                // Hapus file lama jika ada
                if ($pengaduan->lampiran_bukti && file_exists(public_path('lampiran_bukti/' . $pengaduan->lampiran_bukti))) {
                    unlink(public_path('lampiran_bukti/' . $pengaduan->lampiran_bukti));
                }
                
                $file = $request->file('lampiran_bukti');
                $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('lampiran_bukti'), $fileName);
                $data['lampiran_bukti'] = $fileName;
            }
            
            $pengaduan->update($data);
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
            
            // Hapus file lampiran jika ada
            if ($pengaduan->lampiran_bukti && file_exists(public_path('lampiran_bukti/' . $pengaduan->lampiran_bukti))) {
                unlink(public_path('lampiran_bukti/' . $pengaduan->lampiran_bukti));
            }
            
            $pengaduan->delete();
            return redirect()->route('pengaduan.index')
                ->with('success', 'Pengaduan berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
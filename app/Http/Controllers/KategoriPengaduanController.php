<?php

namespace App\Http\Controllers;

use App\Models\KategoriPengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KategoriPengaduanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kategoris = KategoriPengaduan::latest()->paginate(10);
        return view('kategori-pengaduan.index', compact('kategoris'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('kategori-pengaduan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'sla_hari' => 'required|integer|min:1',
            'prioritas' => 'required|in:Rendah,Sedang,Tinggi',
        ], [
            'nama.required' => 'Nama kategori wajib diisi.',
            'sla_hari.required' => 'SLA Hari wajib diisi.',
            'sla_hari.integer' => 'SLA Hari harus berupa angka.',
            'sla_hari.min' => 'SLA Hari minimal 1 hari.',
            'prioritas.required' => 'Prioritas wajib diisi.',
            'prioritas.in' => 'Prioritas harus Rendah, Sedang, atau Tinggi.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            KategoriPengaduan::create($request->all());
            return redirect()->route('kategori-pengaduan.index')
                ->with('success', 'Kategori pengaduan berhasil ditambahkan.');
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
        $kategori = KategoriPengaduan::findOrFail($id);
        return view('kategori-pengaduan.show', compact('kategori'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $kategori = KategoriPengaduan::findOrFail($id);
        return view('kategori-pengaduan.edit', compact('kategori'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $kategori = KategoriPengaduan::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'sla_hari' => 'required|integer|min:1',
            'prioritas' => 'required|in:Rendah,Sedang,Tinggi',
        ], [
            'nama.required' => 'Nama kategori wajib diisi.',
            'sla_hari.required' => 'SLA Hari wajib diisi.',
            'sla_hari.integer' => 'SLA Hari harus berupa angka.',
            'sla_hari.min' => 'SLA Hari minimal 1 hari.',
            'prioritas.required' => 'Prioritas wajib diisi.',
            'prioritas.in' => 'Prioritas harus Rendah, Sedang, atau Tinggi.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $kategori->update($request->all());
            return redirect()->route('kategori-pengaduan.index')
                ->with('success', 'Kategori pengaduan berhasil diperbarui.');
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
            $kategori = KategoriPengaduan::findOrFail($id);
            
            // Cek apakah ada pengaduan yang menggunakan kategori ini
            if ($kategori->pengaduans()->count() > 0) {
                return redirect()->back()
                    ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh pengaduan.');
            }
            
            $kategori->delete();
            return redirect()->route('kategori-pengaduan.index')
                ->with('success', 'Kategori pengaduan berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
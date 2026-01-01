<?php

namespace App\Http\Controllers;

use App\Models\PenilaianLayanan;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PenilaianLayananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $penilaianLayanans = PenilaianLayanan::with('pengaduan')
            ->latest()
            ->get();
        return view('penilaian-layanan.index', compact('penilaianLayanans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pengaduans = Pengaduan::orderBy('nomor_tiket')->get();
        return view('penilaian-layanan.create', compact('pengaduans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pengaduan_id' => 'required|exists:pengaduans,pengaduan_id',
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string',
        ], [
            'pengaduan_id.required' => 'Pengaduan wajib dipilih.',
            'pengaduan_id.exists' => 'Pengaduan tidak ditemukan.',
            'rating.required' => 'Rating wajib diisi.',
            'rating.integer' => 'Rating harus berupa angka.',
            'rating.min' => 'Rating minimal 1.',
            'rating.max' => 'Rating maksimal 5.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            PenilaianLayanan::create($request->all());
            return redirect()->route('penilaian-layanan.index')
                ->with('success', 'Penilaian layanan berhasil ditambahkan.');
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
        $penilaianLayanan = PenilaianLayanan::with('pengaduan')->findOrFail($id);
        return view('penilaian-layanan.show', compact('penilaianLayanan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $penilaianLayanan = PenilaianLayanan::findOrFail($id);
        $pengaduans = Pengaduan::orderBy('nomor_tiket')->get();
        return view('penilaian-layanan.edit', compact('penilaianLayanan', 'pengaduans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $penilaianLayanan = PenilaianLayanan::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'pengaduan_id' => 'required|exists:pengaduans,pengaduan_id',
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string',
        ], [
            'pengaduan_id.required' => 'Pengaduan wajib dipilih.',
            'pengaduan_id.exists' => 'Pengaduan tidak ditemukan.',
            'rating.required' => 'Rating wajib diisi.',
            'rating.integer' => 'Rating harus berupa angka.',
            'rating.min' => 'Rating minimal 1.',
            'rating.max' => 'Rating maksimal 5.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $penilaianLayanan->update($request->all());
            return redirect()->route('penilaian-layanan.index')
                ->with('success', 'Penilaian layanan berhasil diperbarui.');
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
            $penilaianLayanan = PenilaianLayanan::findOrFail($id);
            $penilaianLayanan->delete();
            return redirect()->route('penilaian-layanan.index')
                ->with('success', 'Penilaian layanan berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}

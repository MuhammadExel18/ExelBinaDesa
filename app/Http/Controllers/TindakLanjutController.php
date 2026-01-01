<?php

namespace App\Http\Controllers;

use App\Models\TindakLanjut;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TindakLanjutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tindakLanjuts = TindakLanjut::with('pengaduan')
            ->latest()
            ->get();
        return view('tindak-lanjut.index', compact('tindakLanjuts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pengaduans = Pengaduan::orderBy('nomor_tiket')->get();
        return view('tindak-lanjut.create', compact('pengaduans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pengaduan_id' => 'required|exists:pengaduans,pengaduan_id',
            'petugas' => 'required|string|max:255',
            'aksi' => 'required|string|max:255',
            'catatan' => 'nullable|string',
        ], [
            'pengaduan_id.required' => 'Pengaduan wajib dipilih.',
            'pengaduan_id.exists' => 'Pengaduan tidak ditemukan.',
            'petugas.required' => 'Petugas wajib diisi.',
            'aksi.required' => 'Aksi wajib diisi.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            TindakLanjut::create($request->all());
            return redirect()->route('tindak-lanjut.index')
                ->with('success', 'Tindak lanjut berhasil ditambahkan.');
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
        $tindakLanjut = TindakLanjut::with('pengaduan')->findOrFail($id);
        return view('tindak-lanjut.show', compact('tindakLanjut'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $tindakLanjut = TindakLanjut::findOrFail($id);
        $pengaduans = Pengaduan::orderBy('nomor_tiket')->get();
        return view('tindak-lanjut.edit', compact('tindakLanjut', 'pengaduans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $tindakLanjut = TindakLanjut::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'pengaduan_id' => 'required|exists:pengaduans,pengaduan_id',
            'petugas' => 'required|string|max:255',
            'aksi' => 'required|string|max:255',
            'catatan' => 'nullable|string',
        ], [
            'pengaduan_id.required' => 'Pengaduan wajib dipilih.',
            'pengaduan_id.exists' => 'Pengaduan tidak ditemukan.',
            'petugas.required' => 'Petugas wajib diisi.',
            'aksi.required' => 'Aksi wajib diisi.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $tindakLanjut->update($request->all());
            return redirect()->route('tindak-lanjut.index')
                ->with('success', 'Tindak lanjut berhasil diperbarui.');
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
            $tindakLanjut = TindakLanjut::findOrFail($id);
            $tindakLanjut->delete();
            return redirect()->route('tindak-lanjut.index')
                ->with('success', 'Tindak lanjut berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}

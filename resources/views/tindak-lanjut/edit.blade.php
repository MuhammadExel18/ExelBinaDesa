@extends('layouts.admin')

@section('title', 'Edit Tindak Lanjut')
@section('page-title', 'Edit Tindak Lanjut')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('tindak-lanjut.index') }}">Tindak Lanjut</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Form Edit Tindak Lanjut</h3>
    </div>
    <form action="{{ route('tindak-lanjut.update', $tindakLanjut->tindak_id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="form-group">
                <label for="pengaduan_id">Pengaduan <span class="text-danger">*</span></label>
                <select class="form-control @error('pengaduan_id') is-invalid @enderror" id="pengaduan_id" name="pengaduan_id">
                    <option value="">Pilih Pengaduan</option>
                    @foreach($pengaduans as $pengaduan)
                        <option value="{{ $pengaduan->pengaduan_id }}" {{ old('pengaduan_id', $tindakLanjut->pengaduan_id) == $pengaduan->pengaduan_id ? 'selected' : '' }}>
                            {{ $pengaduan->nomor_tiket }} - {{ $pengaduan->judul }}
                        </option>
                    @endforeach
                </select>
                @error('pengaduan_id')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="petugas">Petugas <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('petugas') is-invalid @enderror" id="petugas" name="petugas" 
                    value="{{ old('petugas', $tindakLanjut->petugas) }}" placeholder="Masukkan nama petugas">
                @error('petugas')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="aksi">Aksi <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('aksi') is-invalid @enderror" id="aksi" name="aksi" 
                    value="{{ old('aksi', $tindakLanjut->aksi) }}" placeholder="Masukkan aksi yang dilakukan">
                @error('aksi')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="catatan">Catatan</label>
                <textarea class="form-control @error('catatan') is-invalid @enderror" id="catatan" name="catatan" 
                    rows="5" placeholder="Masukkan catatan tindak lanjut">{{ old('catatan', $tindakLanjut->catatan) }}</textarea>
                @error('catatan')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('tindak-lanjut.index') }}" class="btn btn-default">Batal</a>
        </div>
    </form>
</div>
@endsection


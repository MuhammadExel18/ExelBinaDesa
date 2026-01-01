@extends('layouts.admin')

@section('title', 'Edit Penilaian Layanan')
@section('page-title', 'Edit Penilaian Layanan')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('penilaian-layanan.index') }}">Penilaian Layanan</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Form Edit Penilaian Layanan</h3>
    </div>
    <form action="{{ route('penilaian-layanan.update', $penilaianLayanan->penilaian_id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="form-group">
                <label for="pengaduan_id">Pengaduan <span class="text-danger">*</span></label>
                <select class="form-control @error('pengaduan_id') is-invalid @enderror" id="pengaduan_id" name="pengaduan_id">
                    <option value="">Pilih Pengaduan</option>
                    @foreach($pengaduans as $pengaduan)
                        <option value="{{ $pengaduan->pengaduan_id }}" {{ old('pengaduan_id', $penilaianLayanan->pengaduan_id) == $pengaduan->pengaduan_id ? 'selected' : '' }}>
                            {{ $pengaduan->nomor_tiket }} - {{ $pengaduan->judul }}
                        </option>
                    @endforeach
                </select>
                @error('pengaduan_id')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="rating">Rating <span class="text-danger">*</span></label>
                <select class="form-control @error('rating') is-invalid @enderror" id="rating" name="rating">
                    <option value="">Pilih Rating</option>
                    <option value="1" {{ old('rating', $penilaianLayanan->rating) == '1' ? 'selected' : '' }}>1 Bintang</option>
                    <option value="2" {{ old('rating', $penilaianLayanan->rating) == '2' ? 'selected' : '' }}>2 Bintang</option>
                    <option value="3" {{ old('rating', $penilaianLayanan->rating) == '3' ? 'selected' : '' }}>3 Bintang</option>
                    <option value="4" {{ old('rating', $penilaianLayanan->rating) == '4' ? 'selected' : '' }}>4 Bintang</option>
                    <option value="5" {{ old('rating', $penilaianLayanan->rating) == '5' ? 'selected' : '' }}>5 Bintang</option>
                </select>
                @error('rating')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
                <small class="form-text text-muted">Pilih rating dari 1 sampai 5 bintang</small>
            </div>
            <div class="form-group">
                <label for="komentar">Komentar</label>
                <textarea class="form-control @error('komentar') is-invalid @enderror" id="komentar" name="komentar" 
                    rows="5" placeholder="Masukkan komentar atau feedback">{{ old('komentar', $penilaianLayanan->komentar) }}</textarea>
                @error('komentar')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('penilaian-layanan.index') }}" class="btn btn-default">Batal</a>
        </div>
    </form>
</div>
@endsection


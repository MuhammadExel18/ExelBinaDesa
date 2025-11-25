@extends('layouts.admin')

@section('title', 'Tambah Kategori Pengaduan')
@section('page-title', 'Tambah Kategori Pengaduan')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('kategori-pengaduan.index') }}">Kategori Pengaduan</a></li>
    <li class="breadcrumb-item active">Tambah</li>
@endsection

@section('content')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Form Tambah Kategori Pengaduan</h3>
    </div>
    <form action="{{ route('kategori-pengaduan.store') }}" method="POST">
        @csrf
        <div class="card-body">
            <div class="form-group">
                <label for="nama">Nama Kategori <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" 
                    value="{{ old('nama') }}" placeholder="Masukkan nama kategori">
                @error('nama')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="sla_hari">SLA Hari <span class="text-danger">*</span></label>
                <input type="number" class="form-control @error('sla_hari') is-invalid @enderror" id="sla_hari" name="sla_hari" 
                    value="{{ old('sla_hari', 7) }}" min="1" placeholder="Masukkan SLA dalam hari">
                @error('sla_hari')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="prioritas">Prioritas <span class="text-danger">*</span></label>
                <select class="form-control @error('prioritas') is-invalid @enderror" id="prioritas" name="prioritas">
                    <option value="">Pilih Prioritas</option>
                    <option value="Rendah" {{ old('prioritas') == 'Rendah' ? 'selected' : '' }}>Rendah</option>
                    <option value="Sedang" {{ old('prioritas', 'Sedang') == 'Sedang' ? 'selected' : '' }}>Sedang</option>
                    <option value="Tinggi" {{ old('prioritas') == 'Tinggi' ? 'selected' : '' }}>Tinggi</option>
                </select>
                @error('prioritas')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('kategori-pengaduan.index') }}" class="btn btn-default">Batal</a>
        </div>
    </form>
</div>
@endsection

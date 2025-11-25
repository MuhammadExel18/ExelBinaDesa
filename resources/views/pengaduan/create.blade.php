@extends('layouts.admin')

@section('title', 'Tambah Pengaduan')
@section('page-title', 'Tambah Pengaduan')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('pengaduan.index') }}">Pengaduan</a></li>
    <li class="breadcrumb-item active">Tambah</li>
@endsection

@section('content')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Form Tambah Pengaduan</h3>
    </div>
    <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="card-body">
            <div class="form-group">
                <label for="warga_id">Warga <span class="text-danger">*</span></label>
                <select class="form-control @error('warga_id') is-invalid @enderror" id="warga_id" name="warga_id">
                    <option value="">Pilih Warga</option>
                    @foreach($wargas as $warga)
                        <option value="{{ $warga->warga_id }}" {{ old('warga_id') == $warga->warga_id ? 'selected' : '' }}>
                            {{ $warga->nama }} @if($warga->nik) ({{ $warga->nik }}) @endif
                        </option>
                    @endforeach
                </select>
                @error('warga_id')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="kategori_id">Kategori Pengaduan <span class="text-danger">*</span></label>
                <select class="form-control @error('kategori_id') is-invalid @enderror" id="kategori_id" name="kategori_id">
                    <option value="">Pilih Kategori</option>
                    @foreach($kategoris as $kategori)
                        <option value="{{ $kategori->kategori_id }}" {{ old('kategori_id') == $kategori->kategori_id ? 'selected' : '' }}>
                            {{ $kategori->nama }} ({{ $kategori->prioritas }})
                        </option>
                    @endforeach
                </select>
                @error('kategori_id')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="judul">Judul <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul" name="judul" 
                    value="{{ old('judul') }}" placeholder="Masukkan judul pengaduan">
                @error('judul')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="deskripsi">Deskripsi <span class="text-danger">*</span></label>
                <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" 
                    rows="5" placeholder="Masukkan deskripsi pengaduan">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="status">Status <span class="text-danger">*</span></label>
                <select class="form-control @error('status') is-invalid @enderror" id="status" name="status">
                    <option value="">Pilih Status</option>
                    <option value="Baru" {{ old('status', 'Baru') == 'Baru' ? 'selected' : '' }}>Baru</option>
                    <option value="Proses" {{ old('status') == 'Proses' ? 'selected' : '' }}>Proses</option>
                    <option value="Selesai" {{ old('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="Ditolak" {{ old('status') == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
                @error('status')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="lampiran_bukti">Lampiran Bukti</label>
                <div class="custom-file">
                    <input type="file" class="custom-file-input @error('lampiran_bukti') is-invalid @enderror" 
                        id="lampiran_bukti" name="lampiran_bukti" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                    <label class="custom-file-label" for="lampiran_bukti">Pilih file...</label>
                    @error('lampiran_bukti')
                        <span class="invalid-feedback d-block">{{ $message }}</span>
                    @enderror
                    <small class="form-text text-muted">Format yang diperbolehkan: JPG, PNG, PDF, DOC, DOCX (Maks. 5 MB)</small>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('pengaduan.index') }}" class="btn btn-default">Batal</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    // Update custom file label
    document.querySelector('#lampiran_bukti').addEventListener('change', function(e) {
        var fileName = e.target.files[0] ? e.target.files[0].name : 'Pilih file...';
        e.target.nextElementSibling.textContent = fileName;
    });
</script>
@endpush

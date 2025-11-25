@extends('layouts.admin')

@section('title', 'Detail Pengaduan')
@section('page-title', 'Detail Pengaduan')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('pengaduan.index') }}">Pengaduan</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Detail Pengaduan</h3>
        <div class="card-tools">
            <a href="{{ route('pengaduan.edit', $pengaduan->pengaduan_id) }}" class="btn btn-warning btn-sm">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('pengaduan.index') }}" class="btn btn-default btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
    <div class="card-body">
        <dl class="row">
            <dt class="col-sm-4">Nomor Tiket</dt>
            <dd class="col-sm-8"><strong>{{ $pengaduan->nomor_tiket }}</strong></dd>
            
            <dt class="col-sm-4">Warga</dt>
            <dd class="col-sm-8">{{ $pengaduan->warga->nama }}</dd>
            
            <dt class="col-sm-4">Kategori</dt>
            <dd class="col-sm-8">{{ $pengaduan->kategoriPengaduan->nama }}</dd>
            
            <dt class="col-sm-4">Judul</dt>
            <dd class="col-sm-8">{{ $pengaduan->judul }}</dd>
            
            <dt class="col-sm-4">Deskripsi</dt>
            <dd class="col-sm-8">{{ $pengaduan->deskripsi }}</dd>
            
            <dt class="col-sm-4">Status</dt>
            <dd class="col-sm-8">
                @if($pengaduan->status == 'Baru')
                    <span class="badge badge-danger">Baru</span>
                @elseif($pengaduan->status == 'Proses')
                    <span class="badge badge-warning">Proses</span>
                @elseif($pengaduan->status == 'Selesai')
                    <span class="badge badge-success">Selesai</span>
                @else
                    <span class="badge badge-secondary">Ditolak</span>
                @endif
            </dd>
            
            @if($pengaduan->lampiran_bukti)
            <dt class="col-sm-4">Lampiran Bukti</dt>
            <dd class="col-sm-8">
                <a href="{{ asset('lampiran_bukti/' . $pengaduan->lampiran_bukti) }}" target="_blank" class="btn btn-sm btn-primary">
                    <i class="fas fa-download"></i> Download File
                </a>
                <span class="ml-2">{{ $pengaduan->lampiran_bukti }}</span>
            </dd>
            @endif
            
            <dt class="col-sm-4">Dibuat</dt>
            <dd class="col-sm-8">{{ $pengaduan->created_at->format('d/m/Y H:i:s') }}</dd>
            
            <dt class="col-sm-4">Diupdate</dt>
            <dd class="col-sm-8">{{ $pengaduan->updated_at->format('d/m/Y H:i:s') }}</dd>
        </dl>
    </div>
</div>
@endsection

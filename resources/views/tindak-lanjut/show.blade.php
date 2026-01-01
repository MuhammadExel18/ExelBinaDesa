@extends('layouts.admin')

@section('title', 'Detail Tindak Lanjut')
@section('page-title', 'Detail Tindak Lanjut')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('tindak-lanjut.index') }}">Tindak Lanjut</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Detail Tindak Lanjut</h3>
        <div class="card-tools">
            <a href="{{ route('tindak-lanjut.edit', $tindakLanjut->tindak_id) }}" class="btn btn-warning btn-sm">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('tindak-lanjut.index') }}" class="btn btn-default btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
    <div class="card-body">
        <dl class="row">
            <dt class="col-sm-4">Nomor Tiket Pengaduan</dt>
            <dd class="col-sm-8">
                <strong>{{ $tindakLanjut->pengaduan->nomor_tiket ?? '-' }}</strong>
                @if($tindakLanjut->pengaduan)
                    <a href="{{ route('pengaduan.show', $tindakLanjut->pengaduan->pengaduan_id) }}" class="btn btn-sm btn-info ml-2">
                        <i class="fas fa-eye"></i> Lihat Pengaduan
                    </a>
                @endif
            </dd>
            
            <dt class="col-sm-4">Judul Pengaduan</dt>
            <dd class="col-sm-8">{{ $tindakLanjut->pengaduan->judul ?? '-' }}</dd>
            
            <dt class="col-sm-4">Petugas</dt>
            <dd class="col-sm-8">{{ $tindakLanjut->petugas }}</dd>
            
            <dt class="col-sm-4">Aksi</dt>
            <dd class="col-sm-8">{{ $tindakLanjut->aksi }}</dd>
            
            <dt class="col-sm-4">Catatan</dt>
            <dd class="col-sm-8">{{ $tindakLanjut->catatan ?? '-' }}</dd>
            
            <dt class="col-sm-4">Dibuat</dt>
            <dd class="col-sm-8">{{ $tindakLanjut->created_at->format('d/m/Y H:i:s') }}</dd>
            
            <dt class="col-sm-4">Diupdate</dt>
            <dd class="col-sm-8">{{ $tindakLanjut->updated_at->format('d/m/Y H:i:s') }}</dd>
        </dl>
    </div>
</div>
@endsection


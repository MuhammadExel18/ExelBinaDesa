@extends('layouts.admin')

@section('title', 'Detail Kategori Pengaduan')
@section('page-title', 'Detail Kategori Pengaduan')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('kategori-pengaduan.index') }}">Kategori Pengaduan</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Detail Kategori Pengaduan</h3>
        <div class="card-tools">
            <a href="{{ route('kategori-pengaduan.edit', $kategori->kategori_id) }}" class="btn btn-warning btn-sm">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('kategori-pengaduan.index') }}" class="btn btn-default btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
    <div class="card-body">
        <dl class="row">
            <dt class="col-sm-4">ID Kategori</dt>
            <dd class="col-sm-8">{{ $kategori->kategori_id }}</dd>
            
            <dt class="col-sm-4">Nama</dt>
            <dd class="col-sm-8">{{ $kategori->nama }}</dd>
            
            <dt class="col-sm-4">SLA Hari</dt>
            <dd class="col-sm-8">{{ $kategori->sla_hari }} hari</dd>
            
            <dt class="col-sm-4">Prioritas</dt>
            <dd class="col-sm-8">
                @if($kategori->prioritas == 'Tinggi')
                    <span class="badge badge-danger">{{ $kategori->prioritas }}</span>
                @elseif($kategori->prioritas == 'Sedang')
                    <span class="badge badge-warning">{{ $kategori->prioritas }}</span>
                @else
                    <span class="badge badge-info">{{ $kategori->prioritas }}</span>
                @endif
            </dd>
            
            <dt class="col-sm-4">Dibuat</dt>
            <dd class="col-sm-8">{{ $kategori->created_at->format('d/m/Y H:i:s') }}</dd>
            
            <dt class="col-sm-4">Diupdate</dt>
            <dd class="col-sm-8">{{ $kategori->updated_at->format('d/m/Y H:i:s') }}</dd>
        </dl>
    </div>
</div>
@endsection

@extends('layouts.admin')

@section('title', 'Detail Warga')
@section('page-title', 'Detail Warga')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('warga.index') }}">Data Warga</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Detail Warga</h3>
        <div class="card-tools">
            <a href="{{ route('warga.edit', $warga->warga_id) }}" class="btn btn-warning btn-sm">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('warga.index') }}" class="btn btn-default btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
    <div class="card-body">
        <dl class="row">
            <dt class="col-sm-4">ID Warga</dt>
            <dd class="col-sm-8">{{ $warga->warga_id }}</dd>
            
            <dt class="col-sm-4">Nama</dt>
            <dd class="col-sm-8">{{ $warga->nama }}</dd>
            
            <dt class="col-sm-4">NIK</dt>
            <dd class="col-sm-8">{{ $warga->nik ?? '-' }}</dd>
            
            <dt class="col-sm-4">Alamat</dt>
            <dd class="col-sm-8">{{ $warga->alamat ?? '-' }}</dd>
            
            <dt class="col-sm-4">No. Telepon</dt>
            <dd class="col-sm-8">{{ $warga->no_telepon ?? '-' }}</dd>
            
            <dt class="col-sm-4">Email</dt>
            <dd class="col-sm-8">{{ $warga->email ?? '-' }}</dd>
            
            <dt class="col-sm-4">Jenis Kelamin</dt>
            <dd class="col-sm-8">
                @if($warga->jenis_kelamin == 'L')
                    Laki-laki
                @elseif($warga->jenis_kelamin == 'P')
                    Perempuan
                @else
                    -
                @endif
            </dd>
            
            <dt class="col-sm-4">Tanggal Lahir</dt>
            <dd class="col-sm-8">{{ $warga->tanggal_lahir ? \Carbon\Carbon::parse($warga->tanggal_lahir)->format('d/m/Y') : '-' }}</dd>
            
            <dt class="col-sm-4">Dibuat</dt>
            <dd class="col-sm-8">{{ $warga->created_at->format('d/m/Y H:i:s') }}</dd>
            
            <dt class="col-sm-4">Diupdate</dt>
            <dd class="col-sm-8">{{ $warga->updated_at->format('d/m/Y H:i:s') }}</dd>
        </dl>
    </div>
</div>
@endsection

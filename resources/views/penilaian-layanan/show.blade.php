@extends('layouts.admin')

@section('title', 'Detail Penilaian Layanan')
@section('page-title', 'Detail Penilaian Layanan')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('penilaian-layanan.index') }}">Penilaian Layanan</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Detail Penilaian Layanan</h3>
        <div class="card-tools">
            <a href="{{ route('penilaian-layanan.edit', $penilaianLayanan->penilaian_id) }}" class="btn btn-warning btn-sm">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('penilaian-layanan.index') }}" class="btn btn-default btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
    <div class="card-body">
        <dl class="row">
            <dt class="col-sm-4">Nomor Tiket Pengaduan</dt>
            <dd class="col-sm-8">
                <strong>{{ $penilaianLayanan->pengaduan->nomor_tiket ?? '-' }}</strong>
                @if($penilaianLayanan->pengaduan)
                    <a href="{{ route('pengaduan.show', $penilaianLayanan->pengaduan->pengaduan_id) }}" class="btn btn-sm btn-info ml-2">
                        <i class="fas fa-eye"></i> Lihat Pengaduan
                    </a>
                @endif
            </dd>
            
            <dt class="col-sm-4">Judul Pengaduan</dt>
            <dd class="col-sm-8">{{ $penilaianLayanan->pengaduan->judul ?? '-' }}</dd>
            
            <dt class="col-sm-4">Rating</dt>
            <dd class="col-sm-8">
                @for($i = 1; $i <= 5; $i++)
                    @if($i <= $penilaianLayanan->rating)
                        <i class="fas fa-star text-warning" style="font-size: 1.5em;"></i>
                    @else
                        <i class="far fa-star text-muted" style="font-size: 1.5em;"></i>
                    @endif
                @endfor
                <span class="ml-2"><strong>({{ $penilaianLayanan->rating }}/5)</strong></span>
            </dd>
            
            <dt class="col-sm-4">Komentar</dt>
            <dd class="col-sm-8">{{ $penilaianLayanan->komentar ?? '-' }}</dd>
            
            <dt class="col-sm-4">Dibuat</dt>
            <dd class="col-sm-8">{{ $penilaianLayanan->created_at->format('d/m/Y H:i:s') }}</dd>
            
            <dt class="col-sm-4">Diupdate</dt>
            <dd class="col-sm-8">{{ $penilaianLayanan->updated_at->format('d/m/Y H:i:s') }}</dd>
        </dl>
    </div>
</div>
@endsection


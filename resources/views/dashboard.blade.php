@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="row">
    <!-- Total Warga Card -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $totalWarga }}</h3>
                <p>Total Warga</p>
            </div>
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
            <a href="{{ route('warga.index') }}" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Total Kategori Card -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $totalKategori }}</h3>
                <p>Kategori Pengaduan</p>
            </div>
            <div class="icon">
                <i class="fas fa-tags"></i>
            </div>
            <a href="{{ route('kategori-pengaduan.index') }}" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Total Pengaduan Card -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $totalPengaduan }}</h3>
                <p>Total Pengaduan</p>
            </div>
            <div class="icon">
                <i class="fas fa-comment-alt"></i>
            </div>
            <a href="{{ route('pengaduan.index') }}" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Pengaduan Baru Card -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ $pengaduanBaru }}</h3>
                <p>Pengaduan Baru</p>
            </div>
            <div class="icon">
                <i class="fas fa-exclamation-circle"></i>
            </div>
            <a href="{{ route('pengaduan.index') }}" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Total Tindak Lanjut Card -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3>{{ $totalTindakLanjut }}</h3>
                <p>Total Tindak Lanjut</p>
            </div>
            <div class="icon">
                <i class="fas fa-tasks"></i>
            </div>
            <a href="{{ route('tindak-lanjut.index') }}" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Total Penilaian Layanan Card -->
    <div class="col-lg-3 col-6">
        <div class="small-box" style="background-color: #ff9800; color: white;">
            <div class="inner">
                <h3>{{ $totalPenilaianLayanan }}</h3>
                <p>Total Penilaian</p>
            </div>
            <div class="icon">
                <i class="fas fa-star"></i>
            </div>
            <a href="{{ route('penilaian-layanan.index') }}" class="small-box-footer" style="color: white !important;">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Rata-rata Rating Card -->
    <div class="col-lg-3 col-6">
        <div class="small-box" style="background-color: #ffc107; color: white;">
            <div class="inner">
                <h3>{{ number_format($rataRataRating ?? 0, 1) }}</h3>
                <p>Rata-rata Rating</p>
            </div>
            <div class="icon">
                <i class="fas fa-star-half-alt"></i>
            </div>
            <a href="{{ route('penilaian-layanan.index') }}" class="small-box-footer" style="color: white !important;">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Pengaduan Selesai Card -->
    <div class="col-lg-3 col-6">
        <div class="small-box" style="background-color: #28a745; color: white;">
            <div class="inner">
                <h3>{{ $pengaduanSelesai }}</h3>
                <p>Pengaduan Selesai</p>
            </div>
            <div class="icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <a href="{{ route('pengaduan.index') }}" class="small-box-footer" style="color: white !important;">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Pengaduan Terbaru -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Pengaduan Terbaru</h3>
                <div class="card-tools">
                    <a href="{{ route('pengaduan.index') }}" class="btn btn-sm btn-primary">
                        Lihat Semua <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>No. Tiket</th>
                            <th>Warga</th>
                            <th>Judul</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pengaduansTerbaru as $pengaduan)
                        <tr>
                            <td>{{ $pengaduan->nomor_tiket }}</td>
                            <td>{{ $pengaduan->warga->nama }}</td>
                            <td>{{ Str::limit($pengaduan->judul, 30) }}</td>
                            <td>
                                @if($pengaduan->status == 'Baru')
                                    <span class="badge badge-danger">Baru</span>
                                @elseif($pengaduan->status == 'Proses')
                                    <span class="badge badge-warning">Proses</span>
                                @elseif($pengaduan->status == 'Selesai')
                                    <span class="badge badge-success">Selesai</span>
                                @else
                                    <span class="badge badge-secondary">Ditolak</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('pengaduan.show', $pengaduan->pengaduan_id) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">Tidak ada data</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Tindak Lanjut Terbaru -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Tindak Lanjut Terbaru</h3>
                <div class="card-tools">
                    <a href="{{ route('tindak-lanjut.index') }}" class="btn btn-sm btn-primary">
                        Lihat Semua <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>No. Tiket</th>
                            <th>Petugas</th>
                            <th>Aksi</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tindakLanjutTerbaru as $tindakLanjut)
                        <tr>
                            <td>{{ $tindakLanjut->pengaduan->nomor_tiket ?? '-' }}</td>
                            <td>{{ $tindakLanjut->petugas }}</td>
                            <td>{{ Str::limit($tindakLanjut->aksi, 25) }}</td>
                            <td>{{ $tindakLanjut->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <a href="{{ route('tindak-lanjut.show', $tindakLanjut->tindak_id) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">Tidak ada data</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Penilaian Layanan Terbaru -->
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Penilaian Layanan Terbaru</h3>
                <div class="card-tools">
                    <a href="{{ route('penilaian-layanan.index') }}" class="btn btn-sm btn-primary">
                        Lihat Semua <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>No. Tiket</th>
                            <th>Rating</th>
                            <th>Komentar</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($penilaianTerbaru as $penilaian)
                        <tr>
                            <td>{{ $penilaian->pengaduan->nomor_tiket ?? '-' }}</td>
                            <td>
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $penilaian->rating)
                                        <i class="fas fa-star text-warning"></i>
                                    @else
                                        <i class="far fa-star text-muted"></i>
                                    @endif
                                @endfor
                                <span class="ml-1">({{ $penilaian->rating }}/5)</span>
                            </td>
                            <td>{{ Str::limit($penilaian->komentar, 40) ?? '-' }}</td>
                            <td>{{ $penilaian->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <a href="{{ route('penilaian-layanan.show', $penilaian->penilaian_id) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">Tidak ada data</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

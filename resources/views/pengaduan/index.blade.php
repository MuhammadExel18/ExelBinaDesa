@extends('layouts.admin')

@section('title', 'Pengaduan')
@section('page-title', 'Pengaduan')

@section('breadcrumb')
    <li class="breadcrumb-item active">Pengaduan</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Pengaduan</h3>
        <div class="card-tools">
            <a href="{{ route('pengaduan.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Pengaduan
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
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengaduans as $pengaduan)
                <tr>
                    <td>{{ $pengaduan->nomor_tiket }}</td>
                    <td>{{ $pengaduan->warga->nama }}</td>
                    <td>{{ Str::limit($pengaduan->judul, 30) }}</td>
                    <td>{{ $pengaduan->kategoriPengaduan->nama }}</td>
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
                    <td>{{ $pengaduan->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <a href="{{ route('pengaduan.show', $pengaduan->pengaduan_id) }}" class="btn btn-sm btn-info">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('pengaduan.edit', $pengaduan->pengaduan_id) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('pengaduan.destroy', $pengaduan->pengaduan_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengaduan ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer clearfix">
        {{ $pengaduans->links() }}
    </div>
</div>
@endsection

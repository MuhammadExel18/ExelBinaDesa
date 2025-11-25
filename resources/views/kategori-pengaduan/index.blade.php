@extends('layouts.admin')

@section('title', 'Kategori Pengaduan')
@section('page-title', 'Kategori Pengaduan')

@section('breadcrumb')
    <li class="breadcrumb-item active">Kategori Pengaduan</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Kategori Pengaduan</h3>
        <div class="card-tools">
            <a href="{{ route('kategori-pengaduan.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Kategori
            </a>
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>SLA Hari</th>
                    <th>Prioritas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategoris as $kategori)
                <tr>
                    <td>{{ $kategori->kategori_id }}</td>
                    <td>{{ $kategori->nama }}</td>
                    <td>{{ $kategori->sla_hari }} hari</td>
                    <td>
                        @if($kategori->prioritas == 'Tinggi')
                            <span class="badge badge-danger">{{ $kategori->prioritas }}</span>
                        @elseif($kategori->prioritas == 'Sedang')
                            <span class="badge badge-warning">{{ $kategori->prioritas }}</span>
                        @else
                            <span class="badge badge-info">{{ $kategori->prioritas }}</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('kategori-pengaduan.show', $kategori->kategori_id) }}" class="btn btn-sm btn-info">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('kategori-pengaduan.edit', $kategori->kategori_id) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('kategori-pengaduan.destroy', $kategori->kategori_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');">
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
                    <td colspan="5" class="text-center">Tidak ada data</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer clearfix">
        {{ $kategoris->links() }}
    </div>
</div>
@endsection

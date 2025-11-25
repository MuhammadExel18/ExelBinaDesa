@extends('layouts.admin')

@section('title', 'Data Warga')
@section('page-title', 'Data Warga')

@section('breadcrumb')
    <li class="breadcrumb-item active">Data Warga</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Warga</h3>
        <div class="card-tools">
            <a href="{{ route('warga.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Warga
            </a>
        </div>
    </div>
    
    <!-- Search and Filter Form -->
    <div class="card-body border-bottom">
        <form action="{{ route('warga.index') }}" method="GET">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="search">Cari</label>
                        <input type="text" class="form-control" id="search" name="search" 
                            value="{{ request('search') }}" placeholder="Cari nama, NIK, email, alamat, atau telepon...">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="jenis_kelamin">Filter Jenis Kelamin</label>
                        <select class="form-control" id="jenis_kelamin" name="jenis_kelamin">
                            <option value="">Semua</option>
                            <option value="L" {{ request('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ request('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="per_page">Per Halaman</label>
                        <select class="form-control" id="per_page" name="per_page">
                            <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                            <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                            <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                            <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> Cari
                            </button>
                            <a href="{{ route('warga.index') }}" class="btn btn-secondary">
                                <i class="fas fa-redo"></i> Reset
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        
        @if(request()->has('search') || request()->has('jenis_kelamin'))
        <div class="mt-2">
            <small class="text-muted">
                Menampilkan hasil pencarian untuk:
                @if(request('search'))
                    <strong>"{{ request('search') }}"</strong>
                @endif
                @if(request('jenis_kelamin'))
                    <strong>{{ request('jenis_kelamin') == 'L' ? 'Laki-laki' : 'Perempuan' }}</strong>
                @endif
            </small>
        </div>
        @endif
    </div>
    
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>NIK</th>
                    <th>Alamat</th>
                    <th>No. Telepon</th>
                    <th>Email</th>
                    <th>Jenis Kelamin</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($wargas as $warga)
                <tr>
                    <td>{{ $warga->warga_id }}</td>
                    <td>{{ $warga->nama }}</td>
                    <td>{{ $warga->nik ?? '-' }}</td>
                    <td>{{ Str::limit($warga->alamat, 30) ?? '-' }}</td>
                    <td>{{ $warga->no_telepon ?? '-' }}</td>
                    <td>{{ $warga->email ?? '-' }}</td>
                    <td>{{ $warga->jenis_kelamin == 'L' ? 'Laki-laki' : ($warga->jenis_kelamin == 'P' ? 'Perempuan' : '-') }}</td>
                    <td>
                        <a href="{{ route('warga.show', $warga->warga_id) }}" class="btn btn-sm btn-info">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('warga.edit', $warga->warga_id) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('warga.destroy', $warga->warga_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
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
                    <td colspan="8" class="text-center">Tidak ada data</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer clearfix">
        <div class="float-left">
            <p class="mb-0">
                Menampilkan {{ $wargas->firstItem() ?? 0 }} sampai {{ $wargas->lastItem() ?? 0 }} 
                dari {{ $wargas->total() }} data
            </p>
        </div>
        <div class="float-right">
            {{ $wargas->links() }}
        </div>
    </div>
</div>
@endsection

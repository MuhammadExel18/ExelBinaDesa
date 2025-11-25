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
        {{ $wargas->links() }}
    </div>
</div>
@endsection

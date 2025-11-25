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
    
    <!-- Filter Section -->
    <div class="card-body border-bottom">
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="filterJenisKelamin">Filter Jenis Kelamin</label>
                    <select class="form-control" id="filterJenisKelamin">
                        <option value="">Semua</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                        <option value="-">Lainnya</option>
                    </select>
                </div>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="button" class="btn btn-secondary" id="btnResetFilter">
                    <i class="fas fa-redo"></i> Reset Filter
                </button>
            </div>
        </div>
    </div>
    
    <div class="card-body">
        <table id="tableWarga" class="table table-bordered table-striped table-hover">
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
                @foreach($wargas as $warga)
                <tr>
                    <td>{{ $warga->warga_id }}</td>
                    <td>{{ $warga->nama }}</td>
                    <td>{{ $warga->nik ?? '-' }}</td>
                    <td>{{ $warga->alamat ?? '-' }}</td>
                    <td>{{ $warga->no_telepon ?? '-' }}</td>
                    <td>{{ $warga->email ?? '-' }}</td>
                    <td>{{ $warga->jenis_kelamin == 'L' ? 'Laki-laki' : ($warga->jenis_kelamin == 'P' ? 'Perempuan' : '-') }}</td>
                    <td>
                        <a href="{{ route('warga.show', $warga->warga_id) }}" class="btn btn-sm btn-info" title="Detail">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('warga.edit', $warga->warga_id) }}" class="btn btn-sm btn-warning" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('warga.destroy', $warga->warga_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        var table = $('#tableWarga').DataTable({
            "responsive": true,
            "lengthChange": true,
            "autoWidth": false,
            "pageLength": 10,
            "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]],
            "language": {
                "url": "https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json"
            },
            "order": [[0, "desc"]],
            "columnDefs": [
                {
                    "targets": [7], // Kolom Aksi
                    "orderable": false,
                    "searchable": false
                }
            ]
        });
        
        // Filter berdasarkan Jenis Kelamin
        $('#filterJenisKelamin').on('change', function() {
            var filterValue = $(this).val();
            if (filterValue === '') {
                // Tampilkan semua
                table.column(6).search('').draw();
            } else {
                // Filter berdasarkan jenis kelamin
                table.column(6).search('^' + filterValue + '$', true, false).draw();
            }
        });
        
        // Reset Filter
        $('#btnResetFilter').on('click', function() {
            $('#filterJenisKelamin').val('');
            table.search('').columns().search('').draw();
        });
    });
</script>
@endpush

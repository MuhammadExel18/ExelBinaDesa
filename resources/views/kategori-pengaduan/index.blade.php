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
    
    <!-- Filter Section -->
    <div class="card-body border-bottom">
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="filterPrioritas">Filter Prioritas</label>
                    <select class="form-control" id="filterPrioritas">
                        <option value="">Semua</option>
                        <option value="Tinggi">Tinggi</option>
                        <option value="Sedang">Sedang</option>
                        <option value="Rendah">Rendah</option>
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
        <table id="tableKategori" class="table table-bordered table-striped table-hover">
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
                @foreach($kategoris as $kategori)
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
                        <a href="{{ route('kategori-pengaduan.show', $kategori->kategori_id) }}" class="btn btn-sm btn-info" title="Detail">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('kategori-pengaduan.edit', $kategori->kategori_id) }}" class="btn btn-sm btn-warning" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('kategori-pengaduan.destroy', $kategori->kategori_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');">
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
        var table = $('#tableKategori').DataTable({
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
                    "targets": [4], // Kolom Aksi
                    "orderable": false,
                    "searchable": false
                }
            ]
        });
        
        // Filter berdasarkan Prioritas
        $('#filterPrioritas').on('change', function() {
            var filterValue = $(this).val();
            if (filterValue === '') {
                table.column(3).search('').draw();
            } else {
                table.column(3).search('^' + filterValue + '$', true, false).draw();
            }
        });
        
        // Reset Filter
        $('#btnResetFilter').on('click', function() {
            $('#filterPrioritas').val('');
            table.search('').columns().search('').draw();
        });
    });
</script>
@endpush
@extends('layouts.admin')

@section('title', 'Tindak Lanjut')
@section('page-title', 'Tindak Lanjut')

@section('breadcrumb')
    <li class="breadcrumb-item active">Tindak Lanjut</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Tindak Lanjut</h3>
        <div class="card-tools">
            <a href="{{ route('tindak-lanjut.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Tindak Lanjut
            </a>
        </div>
    </div>
    
    <!-- Filter Section -->
    <div class="card-body border-bottom">
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="filterStatusPengaduan">Filter Status Pengaduan</label>
                    <select class="form-control" id="filterStatusPengaduan">
                        <option value="">Semua</option>
                        <option value="Baru">Baru</option>
                        <option value="Proses">Proses</option>
                        <option value="Selesai">Selesai</option>
                        <option value="Ditolak">Ditolak</option>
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
        <table id="tableTindakLanjut" class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nomor Tiket</th>
                    <th>Status Pengaduan</th>
                    <th>Petugas</th>
                    <th>Aksi</th>
                    <th>Catatan</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tindakLanjuts as $index => $tindakLanjut)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $tindakLanjut->pengaduan->nomor_tiket ?? '-' }}</td>
                    <td data-status="{{ $tindakLanjut->pengaduan->status ?? '' }}">
                        @if($tindakLanjut->pengaduan)
                            @if($tindakLanjut->pengaduan->status == 'Baru')
                                <span class="badge badge-danger">Baru</span>
                            @elseif($tindakLanjut->pengaduan->status == 'Proses')
                                <span class="badge badge-warning">Proses</span>
                            @elseif($tindakLanjut->pengaduan->status == 'Selesai')
                                <span class="badge badge-success">Selesai</span>
                            @else
                                <span class="badge badge-secondary">Ditolak</span>
                            @endif
                        @else
                            <span class="badge badge-secondary">-</span>
                        @endif
                    </td>
                    <td>{{ $tindakLanjut->petugas }}</td>
                    <td>{{ $tindakLanjut->aksi }}</td>
                    <td>{{ Str::limit($tindakLanjut->catatan, 50) ?? '-' }}</td>
                    <td>{{ $tindakLanjut->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <a href="{{ route('tindak-lanjut.show', $tindakLanjut->tindak_id) }}" class="btn btn-sm btn-info" title="Detail">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('tindak-lanjut.edit', $tindakLanjut->tindak_id) }}" class="btn btn-sm btn-warning" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('tindak-lanjut.destroy', $tindakLanjut->tindak_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus tindak lanjut ini?');">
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
        var table = $('#tableTindakLanjut').DataTable({
            "responsive": true,
            "lengthChange": true,
            "autoWidth": false,
            "pageLength": 10,
            "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]],
            "language": {
                "url": "https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json"
            },
            "order": [[6, "desc"]],
            "columnDefs": [
                {
                    "targets": [7],
                    "orderable": false,
                    "searchable": false
                }
            ]
        });
        
        // Filter berdasarkan Status Pengaduan menggunakan custom filter
        var statusFilter = function(settings, data, dataIndex) {
            var filterStatus = $('#filterStatusPengaduan').val();
            if (filterStatus === '') {
                return true;
            }
            var row = table.row(dataIndex).node();
            var status = $(row).find('td[data-status]').attr('data-status');
            return status == filterStatus;
        };
        
        $.fn.dataTable.ext.search.push(statusFilter);
        
        $('#filterStatusPengaduan').on('change', function() {
            table.draw();
        });
        
        // Reset Filter
        $('#btnResetFilter').on('click', function() {
            $('#filterStatusPengaduan').val('');
            $.fn.dataTable.ext.search.pop(statusFilter);
            table.draw();
            $.fn.dataTable.ext.search.push(statusFilter);
        });
    });
</script>
@endpush


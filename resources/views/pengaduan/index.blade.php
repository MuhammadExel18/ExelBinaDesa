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
    
    <!-- Filter Section -->
    <div class="card-body border-bottom">
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="filterStatus">Filter Status</label>
                    <select class="form-control" id="filterStatus">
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
        <table id="tablePengaduan" class="table table-bordered table-striped table-hover">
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
                @foreach($pengaduans as $pengaduan)
                <tr>
                    <td>{{ $pengaduan->nomor_tiket }}</td>
                    <td>{{ $pengaduan->warga->nama }}</td>
                    <td>{{ $pengaduan->judul }}</td>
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
                        <a href="{{ route('pengaduan.show', $pengaduan->pengaduan_id) }}" class="btn btn-sm btn-info" title="Detail">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('pengaduan.edit', $pengaduan->pengaduan_id) }}" class="btn btn-sm btn-warning" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('pengaduan.destroy', $pengaduan->pengaduan_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengaduan ini?');">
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
        var table = $('#tablePengaduan').DataTable({
            "responsive": true,
            "lengthChange": true,
            "autoWidth": false,
            "pageLength": 10,
            "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]],
            "language": {
                "url": "https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json"
            },
            "order": [[5, "desc"]], // Sort by tanggal (kolom ke-5)
            "columnDefs": [
                {
                    "targets": [6], // Kolom Aksi
                    "orderable": false,
                    "searchable": false
                }
            ]
        });
        
        // Filter berdasarkan Status
        $('#filterStatus').on('change', function() {
            var filterValue = $(this).val();
            if (filterValue === '') {
                table.column(4).search('').draw();
            } else {
                table.column(4).search('^' + filterValue + '$', true, false).draw();
            }
        });
        
        // Reset Filter
        $('#btnResetFilter').on('click', function() {
            $('#filterStatus').val('');
            table.search('').columns().search('').draw();
        });
    });
</script>
@endpush
@extends('layouts.admin')

@section('title', 'Penilaian Layanan')
@section('page-title', 'Penilaian Layanan')

@section('breadcrumb')
    <li class="breadcrumb-item active">Penilaian Layanan</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Penilaian Layanan</h3>
        <div class="card-tools">
            <a href="{{ route('penilaian-layanan.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Penilaian
            </a>
        </div>
    </div>
    
    <!-- Filter Section -->
    <div class="card-body border-bottom">
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="filterRating">Filter Rating</label>
                    <select class="form-control" id="filterRating">
                        <option value="">Semua</option>
                        <option value="1">1 Bintang</option>
                        <option value="2">2 Bintang</option>
                        <option value="3">3 Bintang</option>
                        <option value="4">4 Bintang</option>
                        <option value="5">5 Bintang</option>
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
        <table id="tablePenilaianLayanan" class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nomor Tiket</th>
                    <th>Rating</th>
                    <th>Komentar</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($penilaianLayanans as $index => $penilaian)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $penilaian->pengaduan->nomor_tiket ?? '-' }}</td>
                    <td data-rating="{{ $penilaian->rating }}">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= $penilaian->rating)
                                <i class="fas fa-star text-warning"></i>
                            @else
                                <i class="far fa-star text-muted"></i>
                            @endif
                        @endfor
                        <span class="ml-2">({{ $penilaian->rating }}/5)</span>
                    </td>
                    <td>{{ Str::limit($penilaian->komentar, 50) ?? '-' }}</td>
                    <td>{{ $penilaian->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <a href="{{ route('penilaian-layanan.show', $penilaian->penilaian_id) }}" class="btn btn-sm btn-info" title="Detail">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('penilaian-layanan.edit', $penilaian->penilaian_id) }}" class="btn btn-sm btn-warning" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('penilaian-layanan.destroy', $penilaian->penilaian_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus penilaian ini?');">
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
        var table = $('#tablePenilaianLayanan').DataTable({
            "responsive": true,
            "lengthChange": true,
            "autoWidth": false,
            "pageLength": 10,
            "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]],
            "language": {
                "url": "https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json"
            },
            "order": [[4, "desc"]],
            "columnDefs": [
                {
                    "targets": [5],
                    "orderable": false,
                    "searchable": false
                }
            ]
        });
        
        // Filter berdasarkan Rating menggunakan custom filter
        var ratingFilter = function(settings, data, dataIndex) {
            var filterRating = $('#filterRating').val();
            if (filterRating === '') {
                return true;
            }
            var row = table.row(dataIndex).node();
            var rating = parseInt($(row).find('td[data-rating]').attr('data-rating'));
            return rating == filterRating;
        };
        
        $.fn.dataTable.ext.search.push(ratingFilter);
        
        $('#filterRating').on('change', function() {
            table.draw();
        });
        
        // Reset Filter
        $('#btnResetFilter').on('click', function() {
            $('#filterRating').val('');
            $.fn.dataTable.ext.search.pop(ratingFilter);
            table.draw();
            $.fn.dataTable.ext.search.push(ratingFilter);
        });
    });
</script>
@endpush


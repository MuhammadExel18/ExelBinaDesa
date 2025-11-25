# Panel Admin CRUD dengan AdminLTE

Website panel admin menggunakan template **AdminLTE 3** untuk manajemen data Warga, Kategori Pengaduan, dan Pengaduan.

## Template yang Digunakan

### AdminLTE 3.2
- **Source**: CDN dari `https://cdn.jsdelivr.net/npm/admin-lte@3.2`
- **Template Base**: AdminLTE 3 dengan layout sidebar-mini
- **Referensi Template**: https://adminlte.io/themes/v3/

## Struktur Database

### Tabel `wargas`
- `warga_id` (PK, Auto Increment)
- `nama` (String, Required)
- `nik` (String, Unique, Nullable)
- `alamat` (Text, Nullable)
- `no_telepon` (String, Nullable)
- `email` (Email, Nullable)
- `jenis_kelamin` (Enum: L/P, Nullable)
- `tanggal_lahir` (Date, Nullable)
- `created_at`, `updated_at`

### Tabel `kategori_pengaduans`
- `kategori_id` (PK, Auto Increment)
- `nama` (String, Required)
- `sla_hari` (Integer, Required, Default: 7)
- `prioritas` (Enum: Rendah/Sedang/Tinggi, Required, Default: Sedang)
- `created_at`, `updated_at`

### Tabel `pengaduans`
- `pengaduan_id` (PK, Auto Increment)
- `nomor_tiket` (String, Unique, Auto Generated)
- `warga_id` (FK ke wargas)
- `kategori_id` (FK ke kategori_pengaduans)
- `judul` (String, Required)
- `deskripsi` (Text, Required)
- `status` (Enum: Baru/Proses/Selesai/Ditolak, Required, Default: Baru)
- `lampiran_bukti` (String, Nullable)
- `created_at`, `updated_at`

## Fitur yang Diterapkan

### 1. Redirect
- Setelah create: Redirect ke index dengan flash message success
- Setelah update: Redirect ke index dengan flash message success
- Setelah delete: Redirect ke index dengan flash message success
- Jika validation error: Redirect back dengan error messages

### 2. Validation
- Semua field required memiliki validasi
- Validasi unique untuk NIK (warga)
- Validasi format email
- Validasi enum values
- Pesan error dalam Bahasa Indonesia

### 3. Error/Success Flash Data
- Success messages ditampilkan dengan alert-success
- Error messages ditampilkan dengan alert-danger
- Validation errors ditampilkan dalam list
- Alert dapat ditutup dengan tombol close

### 4. Repopulate Form
- Form otomatis di-repopulate dengan `old()` helper setelah validation error
- Nilai default tetap tersimpan saat edit form
- Menggunakan `old('field', $model->field)` untuk memprioritaskan old value

## Referensi Template

### Form Template (AdminLTE)
**File**: `resources/views/warga/create.blade.php` atau `resources/views/kategori-pengaduan/create.blade.php`

```blade
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Form Tambah</h3>
    </div>
    <form action="{{ route('...') }}" method="POST">
        @csrf
        <div class="card-body">
            <div class="form-group">
                <label for="field">Label <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('field') is-invalid @enderror" 
                    id="field" name="field" value="{{ old('field') }}" placeholder="...">
                @error('field')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('...') }}" class="btn btn-default">Batal</a>
        </div>
    </form>
</div>
```

### Tabel Template (AdminLTE)
**File**: `resources/views/warga/index.blade.php` atau `resources/views/pengaduan/index.blade.php`

```blade
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Data</h3>
        <div class="card-tools">
            <a href="{{ route('...create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah
            </a>
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>Kolom 1</th>
                    <th>Kolom 2</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                <tr>
                    <td>{{ $item->field1 }}</td>
                    <td>{{ $item->field2 }}</td>
                    <td>
                        <a href="{{ route('...show', $item->id) }}" class="btn btn-sm btn-info">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('...edit', $item->id) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('...destroy', $item->id) }}" method="POST" class="d-inline">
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
                    <td colspan="3" class="text-center">Tidak ada data</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer clearfix">
        {{ $items->links() }}
    </div>
</div>
```

### Flash Messages Template
**File**: `resources/views/layouts/admin.blade.php`

```blade
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Sukses!</strong> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Error!</strong> Silakan periksa form di bawah ini.
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif
```

## Routes yang Tersedia

- `GET /` - Redirect ke dashboard
- `GET /dashboard` - Dashboard utama
- `GET /warga` - Index data warga
- `GET /warga/create` - Form tambah warga
- `POST /warga` - Simpan warga baru
- `GET /warga/{id}` - Detail warga
- `GET /warga/{id}/edit` - Form edit warga
- `PUT /warga/{id}` - Update warga
- `DELETE /warga/{id}` - Hapus warga

*(Routes yang sama berlaku untuk `kategori-pengaduan` dan `pengaduan`)*

## Cara Menjalankan

1. Install dependencies:
```bash
composer install
```

2. Setup environment:
```bash
cp .env.example .env
php artisan key:generate
```

3. Jalankan migration:
```bash
php artisan migrate
```

4. Jalankan server:
```bash
php artisan serve
```

5. Buka browser: `http://localhost:8000`

## Git Status

Repository sudah diinisialisasi dan commit pertama sudah dibuat:
```
Commit: 40ea38b
Message: Setup AdminLTE template dan CRUD lengkap untuk Warga, KategoriPengaduan, dan Pengaduan dengan validation, flash messages, dan repopulate form
```

Untuk melakukan push ke remote repository:
```bash
git remote add origin <url-repository>
git branch -M main
git push -u origin main
```


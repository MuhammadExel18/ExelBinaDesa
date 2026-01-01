# ExelBinaDesa - Panel Admin CRUD Pengaduan Bina Desa

Aplikasi web panel admin untuk manajemen data warga, kategori pengaduan, pengaduan, tindak lanjut, dan penilaian layanan menggunakan Laravel dan AdminLTE.

## 📋 Deskripsi Project

ExelBinaDesa adalah sistem informasi berbasis web yang dibangun dengan Laravel Framework untuk mengelola data warga dan pengaduan di lingkungan bina desa. Aplikasi ini menyediakan antarmuka admin yang user-friendly untuk melakukan operasi CRUD (Create, Read, Update, Delete) pada data warga, kategori pengaduan, pengaduan, tindak lanjut, dan penilaian layanan.

## 🎨 Template Admin Panel

Aplikasi ini menggunakan template **AdminLTE 3.2** sebagai basis antarmuka admin.

- **Template**: [AdminLTE - Bootstrap Admin Dashboard Template](https://adminlte.io/)
- **Versi**: AdminLTE 3.2
- **Framework CSS**: Bootstrap 4
- **Icons**: Font Awesome 6.4.0

### Referensi Template
- Website: https://adminlte.io/
- Dokumentasi: https://adminlte.io/docs/3.2/
- Live Preview: Tersedia di website AdminLTE

## 🛠️ Teknologi yang Digunakan

- **Framework**: Laravel 12
- **PHP**: ^8.2
- **Database**: MySQL/SQLite
- **Frontend Template**: AdminLTE 3.2
- **JavaScript Library**: 
  - jQuery 3.6.0
  - DataTables 1.13.7 (untuk tabel interaktif)
  - Bootstrap 4.6.2
- **CSS Framework**: Bootstrap 4

## ✨ Fitur-Fitur Aplikasi

### 1. CRUD Data Warga
- ✅ **Create**: Tambah data warga baru dengan validasi lengkap
- ✅ **Read**: Lihat daftar dan detail data warga
- ✅ **Update**: Edit data warga yang sudah ada
- ✅ **Delete**: Hapus data warga dengan konfirmasi
- ✅ **Search**: Pencarian real-time di semua kolom (nama, NIK, email, alamat, telepon)
- ✅ **Filter**: Filter berdasarkan jenis kelamin (Laki-laki/Perempuan)
- ✅ **Sorting**: Multi-column sorting dengan DataTables
- ✅ **Pagination**: Pagination dengan opsi 10, 25, 50, 100, atau semua data

### 2. CRUD Kategori Pengaduan
- ✅ **Create**: Tambah kategori pengaduan baru
- ✅ **Read**: Lihat daftar dan detail kategori
- ✅ **Update**: Edit kategori pengaduan
- ✅ **Delete**: Hapus kategori (dengan proteksi jika masih digunakan)
- ✅ **Search**: Pencarian real-time
- ✅ **Filter**: Filter berdasarkan prioritas (Tinggi/Sedang/Rendah)
- ✅ **Sorting & Pagination**: Fitur lengkap dengan DataTables

### 3. CRUD Pengaduan
- ✅ **Create**: Tambah pengaduan baru dengan auto-generate nomor tiket
- ✅ **Read**: Lihat daftar dan detail pengaduan
- ✅ **Update**: Edit pengaduan yang sudah ada
- ✅ **Delete**: Hapus pengaduan beserta file lampirannya
- ✅ **Upload File**: Upload lampiran bukti (jpg, png, pdf, doc, docx) ke folder `public/lampiran_bukti/`
- ✅ **Search**: Pencarian real-time di semua kolom
- ✅ **Filter**: Filter berdasarkan status (Baru/Proses/Selesai/Ditolak)
- ✅ **Sorting**: Default sorting berdasarkan tanggal terbaru
- ✅ **Pagination**: Pagination dengan DataTables

### 4. CRUD Tindak Lanjut
- ✅ **Create**: Tambah tindak lanjut untuk pengaduan
- ✅ **Read**: Lihat daftar dan detail tindak lanjut
- ✅ **Update**: Edit tindak lanjut yang sudah ada
- ✅ **Delete**: Hapus tindak lanjut dengan konfirmasi
- ✅ **Relasi**: Terhubung dengan data pengaduan
- ✅ **Search**: Pencarian real-time di semua kolom
- ✅ **Filter**: Filter berdasarkan status pengaduan (Baru/Proses/Selesai/Ditolak)
- ✅ **Sorting**: Default sorting berdasarkan tanggal terbaru
- ✅ **Pagination**: Pagination dengan DataTables

### 5. CRUD Penilaian Layanan
- ✅ **Create**: Tambah penilaian layanan untuk pengaduan
- ✅ **Read**: Lihat daftar dan detail penilaian
- ✅ **Update**: Edit penilaian yang sudah ada
- ✅ **Delete**: Hapus penilaian dengan konfirmasi
- ✅ **Relasi**: Terhubung dengan data pengaduan
- ✅ **Rating System**: Sistem rating 1-5 bintang dengan visualisasi bintang
- ✅ **Search**: Pencarian real-time di semua kolom
- ✅ **Filter**: Filter berdasarkan rating (1-5 bintang)
- ✅ **Sorting**: Default sorting berdasarkan tanggal terbaru
- ✅ **Pagination**: Pagination dengan DataTables

### 6. Dashboard
- ✅ **Statistik Lengkap**: Total warga, kategori, pengaduan, tindak lanjut, dan penilaian
- ✅ **Widget Informasi**: 
  - Total Warga
  - Kategori Pengaduan
  - Total Pengaduan
  - Pengaduan Baru
  - Total Tindak Lanjut
  - Total Penilaian
  - Rata-rata Rating
  - Pengaduan Selesai
- ✅ **Tabel Data Terbaru**: 
  - 5 Pengaduan Terbaru
  - 5 Tindak Lanjut Terbaru
  - 5 Penilaian Layanan Terbaru
- ✅ **Quick Links**: Link cepat ke setiap modul

### 7. Fitur Umum
- ✅ **Validation**: Validasi lengkap dengan pesan error Bahasa Indonesia
- ✅ **Flash Messages**: Notifikasi success/error untuk setiap aksi
- ✅ **Form Repopulate**: Form otomatis diisi ulang saat validation error
- ✅ **Redirect**: Redirect yang proper setelah setiap aksi
- ✅ **DataTables Integration**: Tabel interaktif dengan search, sort, filter, dan pagination
- ✅ **Responsive Design**: Mobile-friendly dengan AdminLTE responsive
- ✅ **Bahasa Indonesia**: Seluruh interface menggunakan Bahasa Indonesia

## 📁 Struktur Database

### Tabel `wargas`
- `warga_id` (Primary Key, Auto Increment)
- `nama` (String, Required)
- `nik` (String, Unique, Nullable)
- `alamat` (Text, Nullable)
- `no_telepon` (String, Nullable)
- `email` (Email, Nullable)
- `jenis_kelamin` (Enum: L/P, Nullable)
- `tanggal_lahir` (Date, Nullable)
- `created_at`, `updated_at` (Timestamps)

### Tabel `kategori_pengaduans`
- `kategori_id` (Primary Key, Auto Increment)
- `nama` (String, Required)
- `sla_hari` (Integer, Required, Default: 7)
- `prioritas` (Enum: Rendah/Sedang/Tinggi, Required, Default: Sedang)
- `created_at`, `updated_at` (Timestamps)

### Tabel `pengaduans`
- `pengaduan_id` (Primary Key, Auto Increment)
- `nomor_tiket` (String, Unique, Auto Generated)
- `warga_id` (Foreign Key ke wargas)
- `kategori_id` (Foreign Key ke kategori_pengaduans)
- `judul` (String, Required)
- `deskripsi` (Text, Required)
- `status` (Enum: Baru/Proses/Selesai/Ditolak, Required, Default: Baru)
- `lampiran_bukti` (String, Nullable) - Nama file yang diupload
- `created_at`, `updated_at` (Timestamps)

### Tabel `tindak_lanjuts`
- `tindak_id` (Primary Key, Auto Increment)
- `pengaduan_id` (Foreign Key ke pengaduans, Cascade Delete)
- `petugas` (String, Required)
- `aksi` (String, Required)
- `catatan` (Text, Nullable)
- `created_at`, `updated_at` (Timestamps)

### Tabel `penilaian_layanans`
- `penilaian_id` (Primary Key, Auto Increment)
- `pengaduan_id` (Foreign Key ke pengaduans, Cascade Delete)
- `rating` (Integer, Required, Min: 1, Max: 5)
- `komentar` (Text, Nullable)
- `created_at`, `updated_at` (Timestamps)

## 🚀 Instalasi dan Setup

### 1. Clone Repository
```bash
git clone https://github.com/MuhammadExel18/ExelBinaDesa.git
cd ExelBinaDesa
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Konfigurasi Database
Edit file `.env` dan sesuaikan konfigurasi database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=username
DB_PASSWORD=password
```

### 5. Jalankan Migration
```bash
php artisan migrate
```

### 6. Buat Folder untuk Upload File
Pastikan folder `public/lampiran_bukti/` sudah ada (akan dibuat otomatis saat aplikasi pertama kali upload file).

### 7. Jalankan Aplikasi
```bash
php artisan serve
```

Aplikasi akan berjalan di `http://localhost:8000`

## 📝 Routes yang Tersedia

### Dashboard
- `GET /` - Redirect ke dashboard
- `GET /dashboard` - Halaman dashboard

### Warga
- `GET /warga` - Daftar warga (dengan DataTables)
- `GET /warga/create` - Form tambah warga
- `POST /warga` - Simpan warga baru
- `GET /warga/{id}` - Detail warga
- `GET /warga/{id}/edit` - Form edit warga
- `PUT /warga/{id}` - Update warga
- `DELETE /warga/{id}` - Hapus warga

### Kategori Pengaduan
- `GET /kategori-pengaduan` - Daftar kategori
- `GET /kategori-pengaduan/create` - Form tambah kategori
- `POST /kategori-pengaduan` - Simpan kategori baru
- `GET /kategori-pengaduan/{id}` - Detail kategori
- `GET /kategori-pengaduan/{id}/edit` - Form edit kategori
- `PUT /kategori-pengaduan/{id}` - Update kategori
- `DELETE /kategori-pengaduan/{id}` - Hapus kategori

### Pengaduan
- `GET /pengaduan` - Daftar pengaduan
- `GET /pengaduan/create` - Form tambah pengaduan
- `POST /pengaduan` - Simpan pengaduan baru
- `GET /pengaduan/{id}` - Detail pengaduan
- `GET /pengaduan/{id}/edit` - Form edit pengaduan
- `PUT /pengaduan/{id}` - Update pengaduan
- `DELETE /pengaduan/{id}` - Hapus pengaduan

### Tindak Lanjut
- `GET /tindak-lanjut` - Daftar tindak lanjut
- `GET /tindak-lanjut/create` - Form tambah tindak lanjut
- `POST /tindak-lanjut` - Simpan tindak lanjut baru
- `GET /tindak-lanjut/{id}` - Detail tindak lanjut
- `GET /tindak-lanjut/{id}/edit` - Form edit tindak lanjut
- `PUT /tindak-lanjut/{id}` - Update tindak lanjut
- `DELETE /tindak-lanjut/{id}` - Hapus tindak lanjut

### Penilaian Layanan
- `GET /penilaian-layanan` - Daftar penilaian layanan
- `GET /penilaian-layanan/create` - Form tambah penilaian
- `POST /penilaian-layanan` - Simpan penilaian baru
- `GET /penilaian-layanan/{id}` - Detail penilaian
- `GET /penilaian-layanan/{id}/edit` - Form edit penilaian
- `PUT /penilaian-layanan/{id}` - Update penilaian
- `DELETE /penilaian-layanan/{id}` - Hapus penilaian

## 🎯 Fitur DataTables

Semua tabel di aplikasi menggunakan [DataTables.net](https://datatables.net/) untuk pengalaman pengguna yang lebih baik:

- **Instant Search**: Pencarian real-time tanpa reload halaman
- **Multi-column Sorting**: Sort berdasarkan beberapa kolom sekaligus
- **Advanced Pagination**: Opsi jumlah data per halaman
- **Column Filtering**: Filter per kolom dengan custom filter:
  - Warga: Filter berdasarkan jenis kelamin (Laki-laki/Perempuan)
  - Kategori Pengaduan: Filter berdasarkan prioritas (Tinggi/Sedang/Rendah)
  - Pengaduan: Filter berdasarkan status (Baru/Proses/Selesai/Ditolak)
  - Tindak Lanjut: Filter berdasarkan status pengaduan (Baru/Proses/Selesai/Ditolak)
  - Penilaian Layanan: Filter berdasarkan rating (1-5 bintang)
- **Custom Filter Functions**: Menggunakan DataTables custom search untuk filter yang lebih akurat
- **Reset Filter**: Tombol reset untuk mengembalikan semua data
- **Responsive**: Otomatis menyesuaikan dengan ukuran layar
- **Bahasa Indonesia**: Interface lengkap dalam Bahasa Indonesia

## 📤 Upload File

Fitur upload file untuk lampiran bukti pengaduan:
- **Lokasi**: `public/lampiran_bukti/`
- **Format yang diperbolehkan**: JPG, JPEG, PNG, PDF, DOC, DOCX
- **Ukuran maksimal**: 5 MB
- **Penamaan file**: Otomatis dengan timestamp + random string untuk menghindari duplikasi
- **File management**: File lama otomatis dihapus saat update/delete

## 🔧 Konfigurasi Tambahan

### DataTables Configuration
DataTables dikonfigurasi dengan:
- Default 10 data per halaman
- Opsi: 10, 25, 50, 100, atau Semua
- Default sorting berdasarkan ID/Date (descending)
- Kolom Aksi tidak bisa di-sort/di-search

### Validation Rules
- Validasi lengkap dengan pesan error Bahasa Indonesia
- Unique validation untuk NIK (warga)
- Email format validation
- File type dan size validation untuk upload

## 📚 Referensi dan Dokumentasi

### Template AdminLTE
- **Website**: https://adminlte.io/
- **Dokumentasi**: https://adminlte.io/docs/3.2/
- **GitHub**: https://github.com/ColorlibHQ/AdminLTE

### DataTables
- **Website**: https://datatables.net/
- **Dokumentasi**: https://datatables.net/manual/

### Laravel
- **Website**: https://laravel.com/
- **Dokumentasi**: https://laravel.com/docs

## 👨‍💻 Developer

- **Nama**: Muhammad Exel
- **GitHub**: [MuhammadExel18](https://github.com/MuhammadExel18)

## 📄 License

Project ini menggunakan MIT License.

## 🙏 Acknowledgments

- [AdminLTE](https://adminlte.io/) - Template admin panel yang digunakan
- [DataTables](https://datatables.net/) - Library untuk tabel interaktif
- [Laravel](https://laravel.com/) - PHP Framework yang powerful
- [Bootstrap](https://getbootstrap.com/) - CSS Framework
- [Font Awesome](https://fontawesome.com/) - Icons library

## 📞 Support

Jika ada pertanyaan atau issue, silakan buat issue di repository GitHub ini.

---

**Dibuat dengan ❤️ menggunakan Laravel dan AdminLTE**

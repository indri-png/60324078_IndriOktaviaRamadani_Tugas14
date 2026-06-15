# 📚 Tugas Pertemuan 14 - Pemrograman Web 2

Nama : Indri Oktavia Ramadani  
NIM : 60324078  
Matkul : Pemweb II (B)

---

## 📖 Deskripsi

Project ini merupakan pengembangan aplikasi **Manajemen Anggota berbasis Laravel** yang digunakan untuk implementasi:

- Auto Generate Kode Anggota
- Export Data Anggota ke Excel
- Advanced Search & Filter Anggota

---

## 🧩 Tugas 1 - Auto Generate Kode Anggota

Fitur ini digunakan untuk membuat kode anggota secara otomatis dengan format:

AGT-[TAHUN]-[NOMOR_URUT]

Contoh:
- AGT-2026-001
- AGT-2026-002
- AGT-2026-003

### Fitur:
- Kode dibuat otomatis berdasarkan tahun berjalan
- Nomor urut otomatis bertambah
- Format 3 digit menggunakan `str_pad`
- Field tidak bisa diedit (readonly)

### Implementasi:
- Menggunakan helper function di controller
- Dipanggil di method `create()`
- Ditampilkan di form input create anggota

### Screenshot
![Auto Generate](screenshots/auto-generate.png)

---

## 📊 Tugas 2 - Export Anggota ke Excel

Fitur export data anggota ke file Excel menggunakan package:

maatwebsite/excel

### Fitur:
- Export seluruh data anggota
- Format file .xlsx
- Nama file otomatis berdasarkan tanggal & waktu
- Data sesuai database

### Kolom Export:
- Kode Anggota
- Nama
- Email
- Telepon
- Alamat
- Tanggal Lahir
- Jenis Kelamin
- Pekerjaan
- Status
- Tanggal Daftar

### Pengujian:
- Klik tombol Export Excel
- File terdownload
- Data sesuai database
- Bisa dibuka di Excel

### Screenshot
![Export Excel](screenshots/export-excel.png)

---

## 🔍 Tugas 3 - Advanced Search & Filter

Fitur untuk mencari dan memfilter data anggota.

### Fitur Search:
- Search nama, email, telepon
- Filter jenis kelamin
- Filter status
- Filter pekerjaan

### Fitur Tambahan:
- Tombol reset filter
- Statistik hasil pencarian:
  - Total anggota
  - Aktif
  - Nonaktif

### Pengujian:
- Search keyword
- Filter data
- Reset filter
- Validasi hasil sesuai

### Screenshot
![Search Filter](screenshots/search-filter.png)

---

## 🏁 Kesimpulan

Project ini berhasil mengimplementasikan:
- Auto generate kode anggota
- Export data ke Excel
- Search & filter data anggota

Semua fitur membantu meningkatkan pengelolaan data anggota pada aplikasi perpustakaan berbasis Laravel.
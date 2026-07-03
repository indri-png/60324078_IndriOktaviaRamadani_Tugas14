# 📚 Tugas Pertemuan 15 - Pemrograman Web 2

**Nama** : Indri Oktavia Ramadani
**NIM** : 60324078
**Matkul** : Pemrograman Web II (B)

---

# 📖 Deskripsi

Project ini merupakan pengembangan aplikasi **Sistem Informasi Perpustakaan berbasis Laravel** dengan menambahkan fitur pengelolaan transaksi peminjaman buku.

Pada pertemuan ini berhasil diimplementasikan beberapa fitur utama, yaitu:

* Pengembalian Buku dan Perhitungan Denda
* Laporan Transaksi beserta Export PDF
* Notifikasi Keterlambatan Pengembalian Buku

---

# 📚 Tugas 1 - Fitur Pengembalian Buku

Fitur ini digunakan untuk melakukan proses pengembalian buku oleh anggota perpustakaan.

### Fitur

* Tombol **Kembalikan Buku** pada halaman detail transaksi
* Update status transaksi menjadi **Dikembalikan**
* Update tanggal pengembalian otomatis
* Perhitungan denda keterlambatan
* Penambahan stok buku secara otomatis setelah dikembalikan

### Perhitungan Denda

Ketentuan denda:

* Rp5.000 per hari keterlambatan
* Denda hanya dihitung jika melewati batas tanggal pengembalian
* Total denda ditampilkan pada halaman detail transaksi

### Pengujian

* Melakukan peminjaman buku
* Mengembalikan buku sebelum jatuh tempo (tanpa denda)
* Mengembalikan buku setelah jatuh tempo (dengan denda)
* Memastikan stok buku bertambah otomatis

### Screenshot

#### Detail Transaksi

![Detail Transaksi](screenshots/detail-transaksi.png)

#### Pengembalian Buku

![Pengembalian Buku](screenshots/pengembalian-buku.png)

---

# 📊 Tugas 2 - Laporan Transaksi

Fitur laporan digunakan untuk melihat seluruh data transaksi peminjaman dengan berbagai filter.

### Fitur

* Filter berdasarkan rentang tanggal
* Filter berdasarkan status transaksi
* Filter berdasarkan anggota
* Menampilkan total transaksi
* Menampilkan total denda
* Export laporan ke format PDF

### Filter

* Dari Tanggal
* Sampai Tanggal
* Status

  * Semua
  * Dipinjam
  * Dikembalikan
* Anggota

### Pengujian

* Filter berdasarkan tanggal
* Filter berdasarkan status
* Filter berdasarkan anggota
* Export laporan ke PDF
* Memastikan data sesuai filter yang dipilih

### Screenshot

#### Halaman Laporan

![Laporan](screenshots/laporan-transaksi.png)

#### Export PDF

![Export PDF](screenshots/export-pdf.png)

---

# 🔔 Tugas 3 - Notifikasi Keterlambatan

Fitur ini digunakan untuk memberikan informasi mengenai buku yang telah melewati batas waktu pengembalian.

## Dashboard Widget

### Fitur

* Card **Buku Terlambat**
* Menampilkan jumlah transaksi yang terlambat
* Menampilkan daftar anggota yang terlambat mengembalikan buku

### Screenshot

![Dashboard Terlambat](screenshots/dashboard-terlambat.png)

---

## Badge Keterlambatan

Pada halaman daftar transaksi ditambahkan badge berwarna merah apabila transaksi telah melewati tanggal pengembalian.

### Fitur

* Badge **Terlambat**
* Menampilkan jumlah hari keterlambatan
* Muncul otomatis jika status masih **Dipinjam** dan melewati tanggal kembali

### Screenshot

![Badge Terlambat](screenshots/dashboard-terlambat.png)

---

## Reminder Pengembalian

Pada halaman detail transaksi ditampilkan peringatan apabila buku belum dikembalikan dan telah melewati batas pengembalian.

### Fitur

* Alert peringatan berwarna merah
* Menampilkan jumlah hari keterlambatan
* Mengingatkan petugas untuk segera melakukan pengembalian buku

### Screenshot

![Reminder Terlambat](screenshots/reminder-terlambat.png)

---

# 🏁 Kesimpulan

Project ini berhasil mengimplementasikan seluruh fitur pada Pertemuan 15, yaitu:

* ✅ Fitur Pengembalian Buku
* ✅ Perhitungan Denda Otomatis
* ✅ Update Stok Buku Otomatis
* ✅ Laporan Transaksi
* ✅ Filter Laporan
* ✅ Export PDF
* ✅ Dashboard Buku Terlambat
* ✅ Badge Keterlambatan
* ✅ Reminder Pengembalian Buku

Seluruh fitur telah diuji dan berjalan dengan baik sehingga dapat membantu pengelolaan transaksi pada Sistem Informasi Perpustakaan berbasis Laravel.

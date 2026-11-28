# 📚 RakBuku — Sistem Informasi Perpustakaan

Aplikasi **Sistem Informasi Perpustakaan** berbasis web untuk keperluan akademik.
Dibangun dengan **PHP + MySQL (mysqli)** tanpa framework maupun Composer,
sehingga langsung bisa dijalankan di environment lokal seperti **XAMPP**.

---

## Daftar Isi

- [Masalah](#masalah)
- [Solusi](#solusi)
- [Hasil](#hasil)
- [Teknologi yang Digunakan](#teknologi-yang-digunakan)
- [Cara Menjalankan Project](#cara-menjalankan-project)
- [Struktur File](#struktur-file)
- [Alur Penggunaan](#alur-penggunaan)
- [Troubleshooting](#troubleshooting)
- [Catatan Keamanan](#catatan-keamanan)

---

## Masalah

Perpustakaan masih mengelola data anggota, koleksi buku, dan peminjaman secara manual. Proses ini menimbulkan
sejumlah masalah:

1. **Pencatatan manual rawan salah & hilang** — data anggota, judul buku, dan
   peminjaman ditulis di buku besar/lembar Excel, sehingga sulit dicari dan
   rentan rusak atau hilang.
2. **Stok buku tidak akurat** — saat buku dipinjam/dikembalikan, jumlah stok
   tidak diperbarui sehingga petugas tidak tahu apakah buku masih tersedia.
3. **Riwayat peminjaman sulit dilacak** — tidak ada catatan status
   (*Dipinjam* / *Dikembalikan* / *Terlambat*) maupun tanggal pinjam-kembali
   yang terpusat.
4. **Proses laporan lambat** — meringkas jumlah anggota, judul buku, dan buku
   yang sedang dipinjam harus dihitung satu per satu.


## Solusi

Dibangun aplikasi web **RakBuku** yang mengelola tiga entitas utama —
**Anggota**, **Buku**, dan **Peminjaman** — dengan pendekatan *CRUD*
(Create, Read, Update, Delete) berbasis PHP prosedural + MySQL.


## Hasil

Setelah solusi diterapkan, dihasilkan aplikasi **RakBuku** dengan hasil sebagai berikut:

### Fitur yang berfungsi

| Modul | Kegiatan |
|---|---|
| Beranda | Ringkasan statistik (jumlah anggota, judul buku, buku yang sedang dipinjam) dan pintasan menu. |
| Anggota | Tambah, ubah, hapus, dan lihat daftar anggota. |
| Buku | Tambah dan lihat katalog buku lengkap dengan badge ketersediaan stok. |
| Peminjaman | Catat peminjaman baru, lihat riwayat beserta status, dan **tandai pengembalian** (stok otomatis kembali +1). |
| Pesan status | Notifikasi sukses/gagal setelah setiap aksi. |
| Responsif | Layout menyesuaikan layar desktop, tablet, dan smartphone. |

### Hasil yang dicapai

- ✅ **Data terpusat** — anggota, buku, dan peminjaman tersimpan rapi di MySQL
  dengan relasi *foreign key* (anggota/buku yang masih punya riwayat tidak bisa
  dihapus begitu saja).
- ✅ **Stok selalu akurat** — pengurangan dan penambahan stok terjadi otomatis
  dalam satu transaksi, sehingga tidak ada selisih stok.
- ✅ **Riwayat peminjaman jelas** — status *Dipinjam* / *Dikembalikan* /
  *Terlambat* beserta tanggal pinjam dan kembali terlihat di satu tabel.
- ✅ **Aman dari SQL injection & XSS** — seluruh query memakai *prepared
  statement* dan seluruh output di-escape.
- ✅ **Tampilan rapi & responsif** — stylesheet bersama, navigasi konsisten,
  kontras warna mengikuti pedoman WCAG AA, komponen kartu/tabel/tombol/badge
  seragam di semua halaman.
- ✅ **Terpisah view & controller** — file tampilan (`*.php` daftar/form) hanya
  menampilkan, sedangkan file proses (`proses*.php`, `hapus*.php`,
  `kembalipeminjaman.php`) hanya berisi logika lalu melakukan *redirect*.
- ✅ **Langsung jalan** — tanpa framework, tanpa Composer; cukup import
  `database.sql` dan buka lewat browser.

---

## Teknologi yang Digunakan

| Teknologi | Peran |
|---|---|
| **PHP** ≥ 7.4 (kompatibel PHP 8.x) | Bahasa pemrosesan sisi server — procedural + mysqli *prepared statement*. |
| **MySQL / MariaDB** | Database relasional (biasanya sudah terpasang bersama XAMPP). |
| **HTML5** | Struktur halaman. |
| **CSS3** | Tampilan (`style.css`) — tanpa framework, tanpa JavaScript eksternal, layout responsif. |
| **XAMPP** (Apache + MySQL) | Web server lokal untuk menjalankan project. |

---

## Cara Menjalankan Project

### 1. Salin project ke folder web

Salin seluruh folder `RakBuku` ke direktori document root XAMPP:

```
C:\xampp\htdocs\RakBuku          (Windows)
/opt/lampp/htdocs/RakBuku        (Linux)
/XAMPP/htdocs/RakBuku            (macOS)
```

### 2. Nyalakan layanan

Buka **XAMPP Control Panel** → klik **Start** pada modul **Apache** dan **MySQL**.

### 3. Buat & impor database

1. Buka <http://localhost/phpmyadmin>.
2. Klik tab **Import** → pilih file **`database.sql`** yang ada di folder project → **Go**.

   File ini otomatis:
   - membuat database `perpustakaan`,
   - membuat 3 tabel (`anggota`, `buku`, `peminjaman`) lengkap dengan *foreign key*, dan
   - menambahkan beberapa data contoh.

> **Alternatif manual:** buat database bernama `perpustakaan`
> (collation `utf8mb4_unicode_ci`), lalu jalankan isi `database.sql`
> lewat tab **SQL** phpMyAdmin, atau via terminal:
> `mysql -u root < database.sql`

### 4. Sesuaikan koneksi database (jika perlu)

Buka `koneksi.php` dan sesuaikan dengan konfigurasi Anda:

```php
$servername = "localhost";
$username   = "root";          // default XAMPP
$password   = "";              // default XAMPP kosong
$database   = "perpustakaan";
```

### 5. Buka aplikasi di browser

```
http://localhost/RakBuku/
```

![image Alt](image_url)

Selesai — halaman beranda akan menampilkan statistik dari data yang sudah diimpor.

> **Catatan:** tidak perlu Composer, Node.js, atau framework apa pun.

---

## Struktur File

```
RakBuku/
├── index.php               → Halaman beranda + statistik
├── anggota.php             → Daftar anggota (read)
├── buku.php                → Daftar buku (read)
├── peminjaman.php          → Daftar peminjaman (read + aksi kembali)
│
├── tambahanggota.php       → Form tambah anggota
├── tambahbuku.php          → Form tambah buku
├── tambahpeminjaman.php    → Form tambah peminjaman
├── editanggota.php         → Form edit anggota
│
├── prosesanggota.php       → Simpan anggota baru
├── proseseditanggota.php   → Simpan perubahan anggota
├── prosesbuku.php          → Simpan buku baru
├── prosespeminjaman.php    → Simpan peminjaman + kurangi stok (transaksi)
├── hapusanggota.php        → Hapus anggota
├── kembalipeminjaman.php   → Tandai buku kembali + tambah stok (transaksi)
│
├── header.php              → Bagian atas setiap halaman (nav + pesan)
├── footer.php              → Bagian bawah setiap halaman
├── style.css               → Stylesheet utama (layout, warna, kontras)
├── koneksi.php             → Koneksi ke database
│
├── database.sql            → Skema + data contoh (file impor)
└── README.md               → Dokumentasi ini
```

---

## Alur Penggunaan

1. **Beranda** → lihat ringkasan jumlah anggota, buku, dan peminjaman aktif.
2. **Anggota** → `+ Tambah Anggota` → isi form → `Simpan Data`.
   Untuk mengubah, klik **Edit**; untuk menghapus, klik **Hapus** (ada konfirmasi).
3. **Buku** → `+ Tambah Buku` → isi form → `Simpan Buku`.
   Badge hijau menandakan stok tersedia, merah menandakan stok habis.
4. **Peminjaman** → `+ Tambah Peminjaman` → pilih anggota, pilih buku (yang stoknya > 0),
   isi tanggal pinjam → `Simpan Peminjaman`.
   Saat disimpan, **stok buku otomatis berkurang 1**.
5. Klik **Tandai Kembali** pada baris peminjaman untuk mengembalikan buku →
   status berubah menjadi *Dikembalikan*, tanggal terisi otomatis, dan **stok kembali +1**.

---

## Troubleshooting

| Gejala | Solusi |
|---|---|
| `Koneksi gagal: ...` | Pastikan MySQL berjalan, dan database `perpustakaan` sudah diimpor (`database.sql`). Cek kredensial di `koneksi.php`. |
| Halaman 404 / tidak ditemukan | Pastikan folder bernama `RakBuku` dan berada di `htdocs`, akses `http://localhost/RakBuku/`. |
| Halaman tampil tanpa styling | Pastikan file `style.css` berada di folder yang sama dengan file `.php`. |
| `Table 'perpustakaan.anggota' doesn't exist` | Impor ulang `database.sql` lewat phpMyAdmin. |
| Data anggota tidak tersimpan | Pastikan tidak ada perubahan pada `name` attribute form dan file `prosesanggota.php` tidak dimodifikasi sebagian. |
| Anggota tidak bisa dihapus | Anggota tersebut masih punya riwayat peminjaman (dibatasi *foreign key*). Riwayat harus ditangani terlebih dahulu. |
| Stok tidak bisa dipinjam | Badge merah `Habis` berarti `jumlah_stok = 0`. Tambah stok buku di tabel `buku` (phpMyAdmin) karena belum ada form edit buku. |
| Perubahan CSS tidak muncul | Lakukan *hard refresh* (`Ctrl + F5`) untuk membersihkan cache browser. |

---

## Catatan Keamanan

- Kredensial database ada di `koneksi.php` dan **tidak boleh** di-commit ke repository publik.
- Untuk penggunaan di jaringan publik/produksi, tambahkan: otentikasi login (*session*),
  CSRF token pada setiap form, HTTPS, serta pembatasan hak akses per peran.
- Saat ini seluruh proses bersifat terbuka (tanpa login) karena ditujukan untuk
  kebutuhan praktikum/pembelajaran.

---

## Lisensi

Bebas digunakan untuk keperluan pendidikan dan pengembangan selanjutnya.

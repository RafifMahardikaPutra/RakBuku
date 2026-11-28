# 📚 RakBuku

Aplikasi **Sistem Informasi Perpustakaan** berbasis web sederhana untuk keperluan akademik
Dibangun dengan **PHP + MySQL (mysqli)** dan dirancang agar langsung bisa dijalankan
di environment lokal seperti **XAMPP** tanpa framework maupun composer.

---

## Daftar Isi

- [Deskripsi](#deskripsi)
- [Fitur](#fitur)
- [Teknologi yang Digunakan](#teknologi-yang-digunakan)
- [Struktur File](#struktur-file)
- [Persyaratan](#persyaratan)
- [Cara Menjalankan](#cara-menjalankan)
- [Alur Penggunaan](#alur-penggunaan)
- [Daftar Bug yang Diperbaiki](#daftar-bug-yang-diperbaiki)
- [Troubleshooting](#troubleshooting)
- [Catatan Keamanan](#catatan-keamanan)

---

## Deskripsi

Project ini adalah aplikasi **CRUD (Create, Read, Update, Delete)** untuk mengelola tiga
entitas utama perpustakaan:

1. **Anggota** — data peminjam (nama, NIM/NIP, jurusan/prodi, no. telepon).
2. **Buku** — katalog koleksi (kode buku, judul, pengarang, tahun terbit, jumlah stok).
3. **Peminjaman** — hubungan antara anggota dan buku, lengkap dengan tanggal pinjam,
   tanggal kembali, dan status peminjaman.

Tampilan menggunakan **stylesheet bersama (`style.css`)** dengan layout *responsive*,
navigasi konsisten di setiap halaman, kontras warna yang mengikuti pedoman WCAG AA
(teks utama minimal 4.5:1 terhadap latar), serta komponen kartu, tabel, tombol, dan
badge status yang seragam.

Setiap proses simpan/hapus dijalankan lewat **prepared statement** (anti SQL injection),
dan setiap output yang berasal dari database selalu di-escape dengan
`htmlspecialchars()` (anti XSS).

---

## Fitur

| Modul | Kegiatan |
|---|---|
| Beranda | Menampilkan ringkasan statistik (jumlah anggota, judul buku, buku yang sedang dipinjam) dan pintasan menu. |
| Anggota | Tambah, ubah, hapus, dan lihat daftar anggota. |
| Buku | Tambah dan lihat katalog buku lengkap dengan badge ketersediaan stok. |
| Peminjaman | Catat peminjaman baru, lihat riwayat beserta status, dan **tandai pengembalian** (stok otomatis kembali +1). |
| Pesan status | Notifikasi sukses/gagal setelah setiap aksi. |
| Responsif | Layout menyesuaikan layar desktop, tablet, dan smartphone. |

Halaman-halaman proses (`proses*.php`, `hapus*.php`, `kembalipeminjaman.php`)
hanya berisi logika PHP dan melakukan *redirect* ke halaman tampilan, sehingga
terpisah antara **view** dan **controller**.

---

## Teknologi yang Digunakan

- **PHP** ≥ 7.4 (uji juga kompatibel dengan PHP 8.x) — procedural + mysqli prepared statement
- **MySQL / MariaDB** — biasanya sudah terpasang bersama XAMPP
- **HTML5 & CSS3** — tanpa framework, tanpa JavaScript eksternal
- **XAMPP** (Apache + MySQL) sebagai web server lokal

---

## Struktur File

```
perpus/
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
├── sql table.txt           → Skema tabel (referensi awal)
└── README.md               → Dokumentasi ini
```

---

## Persyaratan

- **XAMPP** (Apache + MySQL) — <https://www.apachefriends.org/>
  atau kombinasi web server + MySQL/MariaDB lain.
- Browser modern (Chrome, Firefox, Edge, Safari).
- Tidak perlu Composer, Node.js, atau framework apa pun.

---

## Cara Menjalankan

### 1. Salin project ke folder web

Salin seluruh folder `perpus` ke direktori document root XAMPP:

```
C:\xampp\htdocs\perpus          (Windows)
/opt/lampp/htdocs/perpus        (Linux)
/XAMPP/htdocs/perpus             (macOS)
```

### 2. Nyalakan layanan

Buka **XAMPP Control Panel** → klik **Start** pada modul **Apache** dan **MySQL**.

### 3. Buat & impor database

1. Buka <http://localhost/phpmyadmin>.
2. Klik tab **Import** → pilih file **`database.sql`** yang ada di folder project → **Go**.
   File ini otomatis membuat database `perpustakaan`, membuat tiga tabel,
   dan menambahkan beberapa data contoh.

> Alternatif manual: buat database bernama `perpustakaan` (collation `utf8mb4_unicode_ci`),
> lalu jalankan isi `sql table.txt` pada SQL tab phpMyAdmin.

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
http://localhost/perpus/
```

Selesai — halaman beranda akan menampilkan statistik dari data yang sudah diimpor.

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

## Daftar Bug yang Diperbaiki

Berikut masalah yang ditemukan saat review kode dan sudah diperbaiki:

| # | Masalah (sebelum) | Perbaikan |
|---|---|---|
| 1 | Semua halaman meng-link `style.css`, tetapi file tersebut **tidak ada** → tampilan tanpa styling sama sekali. | Dibuat `style.css` lengkap (layout, warna, kontras, responsif). |
| 2 | `index.php` memakai CSS inline dengan `footer { position: fixed }` yang **menutupi konten**. | Footer kini statis di bawah (flex layout), semua styling dipindah ke `style.css`. |
| 3 | **Nama field form tidak cocok** dengan yang dibaca file proses → data tersimpan kosong/notice *undefined index*: <br>• `tambahanggota.php` mengirim `nim`, `jurusan`, `no_telp` sedangkan `prosesanggota.php` membaca `nim_nip`, `jurusan_prodi`, `no_telepon`<br>• `editanggota.php` → `proseseditanggota.php` (masalah sama)<br>• `tambahbuku.php` mengirim `stok`, sedangkan `prosesbuku.php` membaca `jumlah_stok` | Nama field diseragamkan dengan nama kolom database di seluruh form. |
| 4 | Query memakai **interpolasi variabel** (`$_GET['id']`, `$_POST[...]`) → rawan **SQL injection**. | Semua query diubah ke **prepared statement** (`mysqli_prepare`). |
| 5 | Data dari database **di-output mentah** → rawan **XSS**. | Semua output di-escape dengan `htmlspecialchars()`. |
| 6 | `header("Location: ...")` tanpa `exit`, dan pesan error ditampilkan apa adanya. | Setiap redirect diakhiri `exit;`, pesan sukses/gagal memakai flash message terstruktur. |
| 7 | `editanggota.php` tidak mengecek keberadaan data → jika `id` tidak ada, terjadi *fatal error* `$row['id']` pada `null`. | Ada pengecekan `id` dan redirect ke `anggota.php?pesan=tidak_ditemukan`. |
| 8 | `hapusanggota.php` menampilkan pesan mentah ketika gagal karena **foreign key**, pengguna tidak paham penyebabnya. | Error 1451 dikenali dan ditampilkan sebagai pesan yang jelas: anggota masih punya riwayat peminjaman. |
| 9 | Stok buku **tidak pernah dikurangi** saat dipinjam dan tidak dikembalikan saat buku dikembalikan → data stok tidak akurat. | Stok dikelola di dalam **transaksi** (`FOR UPDATE`) pada saat pinjam (−1) dan kembali (+1), disertai tombol **Tandai Kembali**. |
| 10 | Tabel peminjaman tidak menampilkan `status` dan `tanggal_kembali` meskipun kolomnya ada di database. | Kolom status (badge) dan tanggal kembali ikut ditampilkan. |
| 11 | Judul tab halaman tidak konsisten (`buku`, `tambah anggota`, dst.) dan navigasi hanya berisi link *Home*. | Judul tab dinamis + navigasi utama (Beranda / Anggota / Buku / Peminjaman) dengan indikator halaman aktif. |
| 12 | Tidak ada penanganan koneksi database yang gagal. | `koneksi.php` memberi pesan yang mudah dipahami dan `index.php` tetap tampil walau query statistik gagal. |

---

## Troubleshooting

| Gejala | Solusi |
|---|---|
| `Koneksi gagal: ...` | Pastikan MySQL berjalan, dan database `perpustakaan` sudah diimpor (`database.sql`). Cek kredensial di `koneksi.php`. |
| Halaman 404 / tidak ditemukan | Pastikan folder bernama `perpus` dan berada di `htdocs`, akses `http://localhost/perpus/`. |
| Halaman tampil tanpa styling | Pastikan file `style.css` berada di folder yang sama dengan file `.php`. |
| `Table 'perpustakaan.anggota' doesn't exist` | Impor ulang `database.sql` lewat phpMyAdmin. |
| Data anggota tidak tersimpan | Pastikan tidak ada perubahan pada `name` attribute form dan file `prosesanggota.php` tidak dimodifikasi sebagian. |
| Anggota tidak bisa dihapus | Anggota tersebut masih punya riwayat peminjaman (dibatasi foreign key). Riwayat harus ditangani terlebih dahulu. |
| Stok tidak bisa dipinjam | Badge merah `Habis` berarti `jumlah_stok = 0`. Tambah stok buku di tabel `buku` (phpMyAdmin) karena belum ada form edit buku. |
| Perubahan CSS tidak muncul | Lakukan *hard refresh* (`Ctrl + F5`) untuk membersihkan cache browser. |

---

## Catatan Keamanan

- Kredensial database ada di `koneksi.php` dan **tidak boleh** di-commit ke repository publik.
- Untuk penggunaan di jaringan publik/produksi, tambahkan: otentikasi login (session),
  CSRF token pada setiap form, HTTPS, serta pembatasan hak akses per peran.
- Saat ini seluruh proses bersifat terbuka (tanpa login) karena ditujukan untuk
  kebutuhan praktikum/pembelajaran.

---

## Lisensi

Bebas digunakan untuk keperluan pendidikan dan pengembangan selanjutnya.

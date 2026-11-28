<?php
$page_title  = 'Beranda';
$active_page = 'home';

// Statistik ringkas untuk ditampilkan di halaman beranda.
require_once 'koneksi.php';

function jumlah_baris($conn, $sql)
{
    $hasil = @mysqli_query($conn, $sql);
    if (!$hasil) {
        return '—';
    }
    $baris = mysqli_fetch_assoc($hasil);
    return (int) ($baris['total'] ?? 0);
}

$total_anggota   = jumlah_baris($conn, 'SELECT COUNT(*) AS total FROM anggota');
$total_buku      = jumlah_baris($conn, 'SELECT COUNT(*) AS total FROM buku');
$total_dipinjam  = jumlah_baris($conn, "SELECT COUNT(*) AS total FROM peminjaman WHERE status = 'Dipinjam'");

include 'header.php';
?>

<section class="card hero">
    <h1>Sistem Informasi Perpustakaan D3 RPLA</h1>
    <p>
        Kelola data anggota, koleksi buku, dan proses peminjaman dalam satu tempat.
        Cepat, dan ringan.
    </p>
    <div class="hero-badges">
        <span>Manajemen Anggota</span>
        <span>Katalog Buku</span>
        <span>Peminjaman & Pengembalian</span>
    </div>
</section>

<div class="stat-grid">
    <a class="stat-card" href="anggota.php">
        <span class="stat-label">Anggota Terdaftar</span>
        <span class="stat-value"><?php echo $total_anggota; ?></span>
        <span class="stat-link">Lihat data anggota →</span>
    </a>
    <a class="stat-card" href="buku.php">
        <span class="stat-label">Judul Buku</span>
        <span class="stat-value"><?php echo $total_buku; ?></span>
        <span class="stat-link">Lihat katalog buku →</span>
    </a>
    <a class="stat-card" href="peminjaman.php">
        <span class="stat-label">Sedang Dipinjam</span>
        <span class="stat-value"><?php echo $total_dipinjam; ?></span>
        <span class="stat-link">Lihat peminjaman →</span>
    </a>
</div>

<h2 class="section-title">Menu Utama</h2>
<div class="module-grid">
    <a class="module-card" href="anggota.php">
        <div class="module-icon" aria-hidden="true">👥</div>
        <h3>Data Anggota</h3>
        <p>Tambah, ubah, dan hapus data peminjam perpustakaan.</p>
    </a>
    <a class="module-card" href="buku.php">
        <div class="module-icon" aria-hidden="true">📖</div>
        <h3>Data Buku</h3>
        <p>Kelola koleksi: kode buku, judul, pengarang, dan stok.</p>
    </a>
    <a class="module-card" href="peminjaman.php">
        <div class="module-icon" aria-hidden="true">🔄</div>
        <h3>Data Peminjaman</h3>
        <p>Catat peminjaman dan tandai pengembalian buku.</p>
    </a>
</div>

<?php include 'footer.php'; ?>

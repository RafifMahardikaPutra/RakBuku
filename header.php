<?php
/**
 * header.php — bagian atas setiap halaman tampilan.
 *
 * Cara pakai:
 *   $page_title  = 'Judul Tab';   // opsional
 *   $active_page = 'anggota';     // home | anggota | buku | peminjaman
 *   include 'header.php';
 */

// Tombol navigasi aktif
$aktif = $active_page ?? 'home';
$page_title = $page_title ?? 'Perpustakaan D3 RPLA';

// Pesan flash sederhana lewat query string: ?pesan=kodepesan
$daftar_pesan = [
    'simpan_anggota'        => ['sukses', 'Data anggota baru berhasil disimpan.'],
    'ubah_anggota'          => ['sukses', 'Data anggota berhasil diperbarui.'],
    'hapus_anggota'         => ['sukses', 'Data anggota berhasil dihapus.'],
    'simpan_buku'           => ['sukses', 'Data buku baru berhasil disimpan.'],
    'simpan_peminjaman'     => ['sukses', 'Peminjaman berhasil dicatat dan stok buku dikurangi 1.'],
    'kembali_peminjaman'    => ['sukses', 'Buku berhasil dikembalikan dan stok dikembalikan.'],
    'stok_habis'            => ['gagal', 'Stok buku sedang habis, tidak bisa dipinjam.'],
    'hapus_anggota_gagal'   => ['gagal', 'Anggota tidak bisa dihapus karena masih tercatat dalam riwayat peminjaman.'],
    'tidak_ditemukan'       => ['gagal', 'Data yang diminta tidak ditemukan.'],
    'tidak_valid'           => ['gagal', 'Permintaan tidak valid, silakan ulangi dari menu.'],
    'gagal_simpan'          => ['gagal', 'Terjadi kesalahan saat menyimpan data. Silakan coba lagi.'],
];

$kode_pesan = $_GET['pesan'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($page_title); ?> · Perpustakaan D3 RPLA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="index.php">
            <span class="brand-mark">P</span>
            <span>Perpustakaan <strong>D3 RPLA</strong></span>
        </a>
        <nav class="nav">
            <a href="index.php" class="<?php echo $aktif === 'home' ? 'active' : ''; ?>">Beranda</a>
            <a href="anggota.php" class="<?php echo $aktif === 'anggota' ? 'active' : ''; ?>">Anggota</a>
            <a href="buku.php" class="<?php echo $aktif === 'buku' ? 'active' : ''; ?>">Buku</a>
            <a href="peminjaman.php" class="<?php echo $aktif === 'peminjaman' ? 'active' : ''; ?>">Peminjaman</a>
        </nav>
    </div>
</header>

<main class="container">
<?php if ($kode_pesan !== '' && isset($daftar_pesan[$kode_pesan])) :
    [$tipe, $teks] = $daftar_pesan[$kode_pesan]; ?>
    <div class="alert alert-<?php echo $tipe; ?>" role="status">
        <span aria-hidden="true"><?php echo $tipe === 'sukses' ? '✓' : '⚠'; ?></span>
        <span><?php echo htmlspecialchars($teks); ?></span>
    </div>
<?php endif; ?>

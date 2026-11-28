<?php
/**
 * prosesbuku.php — menyimpan data buku baru (prepared statement).
 */
require_once 'koneksi.php';

$ambil = static function (string $key): string {
    return isset($_POST[$key]) ? trim((string) $_POST[$key]) : '';
};

$kode_buku    = $ambil('kode_buku');
$judul        = $ambil('judul');
$pengarang    = $ambil('pengarang');
$tahun_terbit = $ambil('tahun_terbit');
$jumlah_stok  = $ambil('jumlah_stok');

$tahun = (int) $tahun_terbit;
$stok  = (int) $jumlah_stok;
$tahun_sekarang = (int) date('Y') + 1;

if ($kode_buku === '' || $judul === '' || $pengarang === ''
    || $tahun < 1900 || $tahun > $tahun_sekarang || $stok < 0) {
    header('Location: tambahbuku.php?pesan=tidak_valid');
    exit;
}

$stmt = mysqli_prepare(
    $conn,
    'INSERT INTO buku (kode_buku, judul, pengarang, tahun_terbit, jumlah_stok) VALUES (?, ?, ?, ?, ?)'
);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, 'sssii', $kode_buku, $judul, $pengarang, $tahun, $stok);
    $sukses = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
} else {
    $sukses = false;
}

if ($sukses) {
    header('Location: buku.php?pesan=simpan_buku');
} else {
    error_log('Gagal menyimpan buku: ' . mysqli_error($conn));
    header('Location: tambahbuku.php?pesan=gagal_simpan');
}
exit;

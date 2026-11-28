<?php
/**
 * kembalipeminjaman.php — menandai peminjaman sudah dikembalikan
 * dan mengembalikan stok buku (+1) di dalam transaksi.
 */
require_once 'koneksi.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    header('Location: peminjaman.php?pesan=tidak_valid');
    exit;
}

mysqli_begin_transaction($conn);

$stmt = mysqli_prepare(
    $conn,
    'SELECT id_buku, status FROM peminjaman WHERE id = ? FOR UPDATE'
);
if (!$stmt) {
    mysqli_rollback($conn);
    header('Location: peminjaman.php?pesan=gagal_simpan');
    exit;
}
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$res     = mysqli_stmt_get_result($stmt);
$peminjaman = $res ? mysqli_fetch_assoc($res) : null;
mysqli_stmt_close($stmt);

if (!$peminjaman) {
    mysqli_rollback($conn);
    header('Location: peminjaman.php?pesan=tidak_ditemukan');
    exit;
}

if ($peminjaman['status'] === 'Dikembalikan') {
    mysqli_rollback($conn);
    header('Location: peminjaman.php?pesan=tidak_valid');
    exit;
}

$stmt = mysqli_prepare(
    $conn,
    "UPDATE peminjaman
        SET status = 'Dikembalikan',
            tanggal_kembali = COALESCE(tanggal_kembali, CURDATE())
      WHERE id = ?"
);
if (!$stmt || !mysqli_stmt_bind_param($stmt, 'i', $id) || !mysqli_stmt_execute($stmt)) {
    if ($stmt) {
        mysqli_stmt_close($stmt);
    }
    mysqli_rollback($conn);
    header('Location: peminjaman.php?pesan=gagal_simpan');
    exit;
}
mysqli_stmt_close($stmt);

$stmt = mysqli_prepare($conn, 'UPDATE buku SET jumlah_stok = jumlah_stok + 1 WHERE id = ?');
$id_buku = (int) $peminjaman['id_buku'];
if (!$stmt || !mysqli_stmt_bind_param($stmt, 'i', $id_buku) || !mysqli_stmt_execute($stmt)) {
    if ($stmt) {
        mysqli_stmt_close($stmt);
    }
    mysqli_rollback($conn);
    header('Location: peminjaman.php?pesan=gagal_simpan');
    exit;
}
mysqli_stmt_close($stmt);

mysqli_commit($conn);
header('Location: peminjaman.php?pesan=kembali_peminjaman');
exit;

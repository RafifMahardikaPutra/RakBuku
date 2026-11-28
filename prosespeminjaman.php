<?php
/**
 * prosespeminjaman.php — mencatat peminjaman buku.
 * Stok buku dikurangi 1 di dalam transaksi supaya tidak pernah minus.
 */
require_once 'koneksi.php';

$id_anggota   = isset($_POST['id_anggota']) ? (int) $_POST['id_anggota'] : 0;
$id_buku      = isset($_POST['id_buku']) ? (int) $_POST['id_buku'] : 0;
$tanggal_pinjam = isset($_POST['tanggal_pinjam']) ? trim((string) $_POST['tanggal_pinjam']) : '';

$tanggal_valid = (bool) DateTime::createFromFormat('Y-m-d', $tanggal_pinjam);

if ($id_anggota <= 0 || $id_buku <= 0 || !$tanggal_valid) {
    header('Location: tambahpeminjaman.php?pesan=tidak_valid');
    exit;
}

$tujuan_gagal = 'tambahpeminjaman.php?pesan=gagal_simpan';

mysqli_begin_transaction($conn);

// Kunci baris buku agar dua transaksi bersamaan tidak mengurangi stok ganda.
$stmt = mysqli_prepare($conn, 'SELECT jumlah_stok FROM buku WHERE id = ? FOR UPDATE');
if (!$stmt) {
    mysqli_rollback($conn);
    header('Location: ' . $tujuan_gagal);
    exit;
}
mysqli_stmt_bind_param($stmt, 'i', $id_buku);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$buku = $res ? mysqli_fetch_assoc($res) : null;
mysqli_stmt_close($stmt);

if (!$buku) {
    mysqli_rollback($conn);
    header('Location: tambahpeminjaman.php?pesan=tidak_ditemukan');
    exit;
}

if ((int) $buku['jumlah_stok'] <= 0) {
    mysqli_rollback($conn);
    header('Location: tambahpeminjaman.php?pesan=stok_habis');
    exit;
}

$stmt = mysqli_prepare($conn, 'UPDATE buku SET jumlah_stok = jumlah_stok - 1 WHERE id = ?');
if (!$stmt || !mysqli_stmt_bind_param($stmt, 'i', $id_buku) || !mysqli_stmt_execute($stmt)) {
    if ($stmt) {
        mysqli_stmt_close($stmt);
    }
    mysqli_rollback($conn);
    header('Location: ' . $tujuan_gagal);
    exit;
}
mysqli_stmt_close($stmt);

$stmt = mysqli_prepare(
    $conn,
    'INSERT INTO peminjaman (id_anggota, id_buku, tanggal_pinjam, status) VALUES (?, ?, ?, "Dipinjam")'
);
if (!$stmt || !mysqli_stmt_bind_param($stmt, 'iis', $id_anggota, $id_buku, $tanggal_pinjam)
    || !mysqli_stmt_execute($stmt)) {
    if ($stmt) {
        mysqli_stmt_close($stmt);
    }
    mysqli_rollback($conn);
    // Kemungkinan besar anggota/buku tidak ada (foreign key).
    header('Location: tambahpeminjaman.php?pesan=tidak_ditemukan');
    exit;
}
mysqli_stmt_close($stmt);

mysqli_commit($conn);
header('Location: peminjaman.php?pesan=simpan_peminjaman');
exit;

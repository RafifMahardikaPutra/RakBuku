<?php
/**
 * hapusanggota.php — menghapus data anggota (prepared statement).
 * Anggota yang masih punya riwayat peminjaman tidak bisa dihapus
 * karena dibatasi foreign key, maka pengguna diberi pesan yang jelas.
 */
require_once 'koneksi.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    header('Location: anggota.php?pesan=tidak_valid');
    exit;
}

$stmt = mysqli_prepare($conn, 'DELETE FROM anggota WHERE id = ?');

if ($stmt) {
    mysqli_stmt_bind_param($stmt, 'i', $id);
    $sukses  = mysqli_stmt_execute($stmt);
    $kode_db = mysqli_errno($conn);
    mysqli_stmt_close($stmt);
} else {
    $sukses  = false;
    $kode_db = mysqli_errno($conn);
}

if ($sukses) {
    header('Location: anggota.php?pesan=hapus_anggota');
} else {
    // 1451 = row is referenced by a foreign key constraint
    $kode = ($kode_db === 1451) ? 'hapus_anggota_gagal' : 'gagal_simpan';
    if ($kode === 'gagal_simpan') {
        error_log('Gagal menghapus anggota: ' . mysqli_error($conn));
    }
    header('Location: anggota.php?pesan=' . $kode);
}
exit;

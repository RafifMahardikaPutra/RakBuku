<?php
/**
 * proseseditanggota.php — memperbarui data anggota (prepared statement).
 */
require_once 'koneksi.php';

$ambil = static function (string $key): string {
    return isset($_POST[$key]) ? trim((string) $_POST[$key]) : '';
};

$id            = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$nama          = $ambil('nama');
$nim_nip       = $ambil('nim_nip');
$jurusan_prodi = $ambil('jurusan_prodi');
$no_telepon    = $ambil('no_telepon');

if ($id <= 0 || $nama === '' || $nim_nip === '' || $jurusan_prodi === '' || $no_telepon === '') {
    header('Location: anggota.php?pesan=tidak_valid');
    exit;
}

$stmt = mysqli_prepare(
    $conn,
    'UPDATE anggota SET nama = ?, nim_nip = ?, jurusan_prodi = ?, no_telepon = ? WHERE id = ?'
);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, 'ssssi', $nama, $nim_nip, $jurusan_prodi, $no_telepon, $id);
    $sukses = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
} else {
    $sukses = false;
}

if ($sukses) {
    header('Location: anggota.php?pesan=ubah_anggota');
} else {
    error_log('Gagal memperbarui anggota: ' . mysqli_error($conn));
    header('Location: editanggota.php?id=' . $id . '&pesan=gagal_simpan');
}
exit;

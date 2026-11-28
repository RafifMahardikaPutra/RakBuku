<?php
/**
 * prosesanggota.php — menyimpan data anggota baru (prepared statement).
 */
require_once 'koneksi.php';

$ambil = static function (string $key): string {
    return isset($_POST[$key]) ? trim((string) $_POST[$key]) : '';
};

$nama          = $ambil('nama');
$nim_nip       = $ambil('nim_nip');
$jurusan_prodi = $ambil('jurusan_prodi');
$no_telepon    = $ambil('no_telepon');

if ($nama === '' || $nim_nip === '' || $jurusan_prodi === '' || $no_telepon === '') {
    header('Location: tambahanggota.php?pesan=tidak_valid');
    exit;
}

$stmt = mysqli_prepare(
    $conn,
    'INSERT INTO anggota (nama, nim_nip, jurusan_prodi, no_telepon) VALUES (?, ?, ?, ?)'
);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, 'ssss', $nama, $nim_nip, $jurusan_prodi, $no_telepon);
    $sukses = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
} else {
    $sukses = false;
}

if ($sukses) {
    header('Location: anggota.php?pesan=simpan_anggota');
} else {
    error_log('Gagal menyimpan anggota: ' . mysqli_error($conn));
    header('Location: tambahanggota.php?pesan=gagal_simpan');
}
exit;

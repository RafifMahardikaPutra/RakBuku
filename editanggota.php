<?php
$page_title  = 'Edit Anggota';
$active_page = 'anggota';

require_once 'koneksi.php';

$id     = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$row    = null;
$result = null;

if ($id > 0) {
    $stmt = mysqli_prepare($conn, 'SELECT id, nama, nim_nip, jurusan_prodi, no_telepon FROM anggota WHERE id = ?');
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row    = $result ? mysqli_fetch_assoc($result) : null;
        mysqli_stmt_close($stmt);
    }
}

if (!$row) {
    header('Location: anggota.php?pesan=tidak_ditemukan');
    exit;
}

include 'header.php';
?>

<div class="page-head">
    <div>
        <h1>Edit Data Anggota</h1>
        <p class="page-sub">Perbarui informasi anggota dengan ID <?php echo (int) $row['id']; ?>.</p>
    </div>
</div>

<div class="card">
    <form action="proseseditanggota.php" method="POST">
        <input type="hidden" name="id" value="<?php echo (int) $row['id']; ?>">

        <div class="form-grid">
            <div class="form-group full">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" maxlength="255"
                       value="<?php echo htmlspecialchars($row['nama']); ?>" required>
            </div>

            <div class="form-group">
                <label for="nim_nip">NIM / NIP</label>
                <input type="text" id="nim_nip" name="nim_nip" maxlength="20"
                       value="<?php echo htmlspecialchars($row['nim_nip']); ?>" required>
            </div>

            <div class="form-group">
                <label for="no_telepon">No. Telepon</label>
                <input type="tel" id="no_telepon" name="no_telepon" maxlength="15"
                       value="<?php echo htmlspecialchars($row['no_telepon']); ?>" required>
            </div>

            <div class="form-group full">
                <label for="jurusan_prodi">Jurusan / Prodi</label>
                <input type="text" id="jurusan_prodi" name="jurusan_prodi" maxlength="100"
                       value="<?php echo htmlspecialchars($row['jurusan_prodi']); ?>" required>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">Simpan Perubahan</button>
            <a href="anggota.php" class="btn btn-sec">Batal</a>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>

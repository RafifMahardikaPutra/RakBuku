<?php
$page_title  = 'Tambah Peminjaman';
$active_page = 'peminjaman';

require_once 'koneksi.php';

$daftar_anggota = [];
$daftar_buku    = [];

$result = mysqli_query($conn, 'SELECT id, nama FROM anggota ORDER BY nama ASC');
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $daftar_anggota[] = $row;
    }
}

$result = mysqli_query($conn, 'SELECT id, kode_buku, judul, jumlah_stok FROM buku ORDER BY judul ASC');
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $daftar_buku[] = $row;
    }
}

include 'header.php';
?>

<div class="page-head">
    <div>
        <h1>Tambah Peminjaman</h1>
        <p class="page-sub">Catat anggota yang meminjam buku. Stok akan otomatis berkurang 1.</p>
    </div>
</div>

<div class="card">
    <form action="prosespeminjaman.php" method="POST">
        <div class="form-grid">
            <div class="form-group full">
                <label for="id_anggota">Anggota</label>
                <select id="id_anggota" name="id_anggota" required>
                    <option value="">— Pilih Anggota —</option>
                    <?php if (empty($daftar_anggota)) : ?>
                        <option value="" disabled>Belum ada data anggota</option>
                    <?php else : foreach ($daftar_anggota as $anggota) : ?>
                        <option value="<?php echo (int) $anggota['id']; ?>">
                            <?php echo htmlspecialchars($anggota['nama']); ?>
                        </option>
                    <?php endforeach; endif; ?>
                </select>
                <?php if (empty($daftar_anggota)) : ?>
                    <p class="hint">Tambahkan anggota terlebih dahulu di menu Anggota.</p>
                <?php endif; ?>
            </div>

            <div class="form-group full">
                <label for="id_buku">Buku</label>
                <select id="id_buku" name="id_buku" required>
                    <option value="">— Pilih Buku —</option>
                    <?php if (empty($daftar_buku)) : ?>
                        <option value="" disabled>Belum ada data buku</option>
                    <?php else : foreach ($daftar_buku as $buku) :
                        $stok = (int) $buku['jumlah_stok']; ?>
                        <option value="<?php echo (int) $buku['id']; ?>" <?php echo $stok <= 0 ? 'disabled' : ''; ?>>
                            <?php echo htmlspecialchars($buku['judul']); ?>
                            (<?php echo htmlspecialchars($buku['kode_buku']); ?>) ·
                            <?php echo $stok > 0 ? 'stok ' . $stok : 'stok habis'; ?>
                        </option>
                    <?php endforeach; endif; ?>
                </select>
                <p class="hint">Buku dengan stok habis tidak dapat dipilih.</p>
            </div>

            <div class="form-group full">
                <label for="tanggal_pinjam">Tanggal Pinjam</label>
                <input type="date" id="tanggal_pinjam" name="tanggal_pinjam"
                       value="<?php echo date('Y-m-d'); ?>" required>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">Simpan Peminjaman</button>
            <a href="peminjaman.php" class="btn btn-sec">Batal</a>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>

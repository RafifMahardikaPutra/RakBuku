<?php
$page_title  = 'Tambah Buku';
$active_page = 'buku';

include 'header.php';
?>

<div class="page-head">
    <div>
        <h1>Tambah Buku Baru</h1>
        <p class="page-sub">Masukkan judul koleksi beserta detailnya.</p>
    </div>
</div>

<div class="card">
    <form action="prosesbuku.php" method="POST">
        <div class="form-grid">
            <div class="form-group">
                <label for="kode_buku">Kode Buku</label>
                <input type="text" id="kode_buku" name="kode_buku" placeholder="Contoh: BKU-001" maxlength="20" required>
            </div>

            <div class="form-group">
                <label for="pengarang">Pengarang</label>
                <input type="text" id="pengarang" name="pengarang" placeholder="Contoh: Andrea Hirata" maxlength="255" required>
            </div>

            <div class="form-group full">
                <label for="judul">Judul Buku</label>
                <input type="text" id="judul" name="judul" placeholder="Contoh: Laskar Pelangi" maxlength="255" required>
            </div>

            <div class="form-group">
                <label for="tahun_terbit">Tahun Terbit</label>
                <input type="number" id="tahun_terbit" name="tahun_terbit"
                       min="1900" max="<?php echo date('Y') + 1; ?>"
                       placeholder="Contoh: 2020" required>
                <p class="hint">Rentang 1900 – <?php echo date('Y') + 1; ?>.</p>
            </div>

            <div class="form-group">
                <label for="jumlah_stok">Jumlah Stok</label>
                <input type="number" id="jumlah_stok" name="jumlah_stok" min="0" step="1" placeholder="Contoh: 5" required>
                <p class="hint">Jumlah eksemplar yang tersedia.</p>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">Simpan Buku</button>
            <a href="buku.php" class="btn btn-sec">Batal</a>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>

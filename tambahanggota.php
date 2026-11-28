<?php
$page_title  = 'Tambah Anggota';
$active_page = 'anggota';

include 'header.php';
?>

<div class="page-head">
    <div>
        <h1>Tambah Anggota Baru</h1>
        <p class="page-sub">Isi data berikut sesuai dengan identitas peminjam.</p>
    </div>
</div>

<div class="card">
    <form action="prosesanggota.php" method="POST">
        <div class="form-grid">
            <div class="form-group full">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" placeholder="Contoh: Budi Santoso" maxlength="255" required>
            </div>

            <div class="form-group">
                <label for="nim_nip">NIM / NIP</label>
                <input type="text" id="nim_nip" name="nim_nip" placeholder="Contoh: 1301210001" maxlength="20" required>
            </div>

            <div class="form-group">
                <label for="no_telepon">No. Telepon</label>
                <input type="tel" id="no_telepon" name="no_telepon" placeholder="Contoh: 081234567890" maxlength="15" required>
            </div>

            <div class="form-group full">
                <label for="jurusan_prodi">Jurusan / Prodi</label>
                <input type="text" id="jurusan_prodi" name="jurusan_prodi" placeholder="Contoh: D3 Rekayasa Perangkat Lunak Aplikasi" maxlength="100" required>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">Simpan Data</button>
            <a href="anggota.php" class="btn btn-sec">Batal</a>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>

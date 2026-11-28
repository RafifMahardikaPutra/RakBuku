<?php
$page_title  = 'Data Anggota';
$active_page = 'anggota';

require_once 'koneksi.php';

$sql    = 'SELECT id, nama, nim_nip, jurusan_prodi, no_telepon FROM anggota ORDER BY id DESC';
$result = mysqli_query($conn, $sql);
$rows   = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
}

include 'header.php';
?>

<div class="page-head">
    <div>
        <h1>Data Anggota</h1>
        <p class="page-sub">Daftar peminjam yang terdaftar di Perpustakaan D3 RPLA.</p>
    </div>
    <a href="tambahanggota.php" class="btn">+ Tambah Anggota</a>
</div>

<?php if (empty($rows)) : ?>
    <div class="empty">
        <p>Belum ada data anggota. Silakan tambahkan anggota pertama.</p>
        <a href="tambahanggota.php" class="btn">+ Tambah Anggota</a>
    </div>
<?php else : ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th class="num">ID</th>
                    <th>Nama</th>
                    <th>NIM / NIP</th>
                    <th>Jurusan / Prodi</th>
                    <th>No. Telepon</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row) : ?>
                <tr>
                    <td class="num"><?php echo (int) $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['nama']); ?></td>
                    <td class="nowrap"><?php echo htmlspecialchars($row['nim_nip']); ?></td>
                    <td><?php echo htmlspecialchars($row['jurusan_prodi']); ?></td>
                    <td class="nowrap"><?php echo htmlspecialchars($row['no_telepon']); ?></td>
                    <td>
                        <div class="table-actions">
                            <a class="btn btn-sm btn-sec" href="editanggota.php?id=<?php echo (int) $row['id']; ?>">Edit</a>
                            <a class="btn btn-sm btn-danger"
                               href="hapusanggota.php?id=<?php echo (int) $row['id']; ?>"
                               onclick="return confirm('Yakin ingin menghapus data anggota ini? Data yang sudah tercatat pada riwayat peminjaman tidak bisa dihapus.');">Hapus</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include 'footer.php'; ?>

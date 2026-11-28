<?php
$page_title  = 'Data Buku';
$active_page = 'buku';

require_once 'koneksi.php';

$sql    = 'SELECT id, kode_buku, judul, pengarang, tahun_terbit, jumlah_stok FROM buku ORDER BY id DESC';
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
        <h1>Data Buku</h1>
        <p class="page-sub">Katalog koleksi yang tersedia di Perpustakaan D3 RPLA.</p>
    </div>
    <a href="tambahbuku.php" class="btn">+ Tambah Buku</a>
</div>

<?php if (empty($rows)) : ?>
    <div class="empty">
        <p>Belum ada data buku. Silakan tambahkan koleksi pertama.</p>
        <a href="tambahbuku.php" class="btn">+ Tambah Buku</a>
    </div>
<?php else : ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th class="num">ID</th>
                    <th>Kode Buku</th>
                    <th>Judul</th>
                    <th>Pengarang</th>
                    <th class="num">Tahun Terbit</th>
                    <th class="num">Stok</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row) : ?>
                <tr>
                    <td class="num"><?php echo (int) $row['id']; ?></td>
                    <td class="nowrap"><?php echo htmlspecialchars($row['kode_buku']); ?></td>
                    <td><?php echo htmlspecialchars($row['judul']); ?></td>
                    <td><?php echo htmlspecialchars($row['pengarang']); ?></td>
                    <td class="num"><?php echo htmlspecialchars($row['tahun_terbit']); ?></td>
                    <td class="num">
                        <?php $stok = (int) $row['jumlah_stok']; ?>
                        <span class="badge <?php echo $stok > 0 ? 'badge-dikembalikan' : 'badge-terlambat'; ?>">
                            <?php echo $stok > 0 ? $stok . ' tersedia' : 'Habis'; ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include 'footer.php'; ?>

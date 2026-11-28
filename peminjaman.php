<?php
$page_title  = 'Data Peminjaman';
$active_page = 'peminjaman';

require_once 'koneksi.php';

$sql = 'SELECT p.id, p.tanggal_pinjam, p.tanggal_kembali, p.status,
               a.nama AS nama_anggota, b.judul AS judul_buku, b.kode_buku
        FROM peminjaman p
        INNER JOIN anggota a ON p.id_anggota = a.id
        INNER JOIN buku b    ON p.id_buku = b.id
        ORDER BY p.id DESC';
$result = mysqli_query($conn, $sql);
$rows   = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
}

$kelas_status = [
    'Dipinjam'      => 'badge-dipinjam',
    'Dikembalikan'  => 'badge-dikembalikan',
    'Terlambat'     => 'badge-terlambat',
];

include 'header.php';
?>

<div class="page-head">
    <div>
        <h1>Data Peminjaman</h1>
        <p class="page-sub">Riwayat peminjaman buku oleh anggota perpustakaan.</p>
    </div>
    <a href="tambahpeminjaman.php" class="btn">+ Tambah Peminjaman</a>
</div>

<?php if (empty($rows)) : ?>
    <div class="empty">
        <p>Belum ada data peminjaman. Silakan catat peminjaman pertama.</p>
        <a href="tambahpeminjaman.php" class="btn">+ Tambah Peminjaman</a>
    </div>
<?php else : ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th class="num">ID</th>
                    <th>Nama Anggota</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row) :
                    $status = $row['status']; ?>
                <tr>
                    <td class="num"><?php echo (int) $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['nama_anggota']); ?></td>
                    <td>
                        <?php echo htmlspecialchars($row['judul_buku']); ?>
                        <br><small class="page-sub"><?php echo htmlspecialchars($row['kode_buku']); ?></small>
                    </td>
                    <td class="nowrap"><?php echo htmlspecialchars($row['tanggal_pinjam']); ?></td>
                    <td class="nowrap"><?php echo $row['tanggal_kembali'] ? htmlspecialchars($row['tanggal_kembali']) : '—'; ?></td>
                    <td>
                        <span class="badge <?php echo $kelas_status[$status] ?? 'badge-netral'; ?>">
                            <?php echo htmlspecialchars($status); ?>
                        </span>
                    </td>
                    <td>
                        <div class="table-actions">
                            <?php if ($status === 'Dipinjam') : ?>
                                <a class="btn btn-sm"
                                   href="kembalipeminjaman.php?id=<?php echo (int) $row['id']; ?>"
                                   onclick="return confirm('Tandai buku ini sudah dikembalikan?');">Tandai Kembali</a>
                            <?php else : ?>
                                <span class="badge badge-netral">Selesai</span>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include 'footer.php'; ?>

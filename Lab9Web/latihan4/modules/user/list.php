<?php
$sql = "SELECT * FROM data_barang ORDER BY id_barang DESC";
$result = mysqli_query($conn, $sql);
?>

<section class="content">
    <h2>Data Barang</h2>
    <p><a href="index.php?page=user/add" class="btn btn-primary">+ Tambah Barang</a></p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Harga Jual</th>
                <th>Harga Beli</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && mysqli_num_rows($result) > 0): ?>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td>
                        <?php if (!empty($row['gambar'])): ?>
                            <img src="gambar/<?= e($row['gambar']); ?>" alt="<?= e($row['nama']); ?>" width="60">
                        <?php else: ?>
                            <span>-</span>
                        <?php endif; ?>
                    </td>
                    <td><?= e($row['nama']); ?></td>
                    <td><?= e($row['kategori']); ?></td>
                    <td><?= formatRupiah((float)$row['harga_jual']); ?></td>
                    <td><?= formatRupiah((float)$row['harga_beli']); ?></td>
                    <td><?= (int)$row['stok']; ?></td>
                    <td>
                        <a href="index.php?page=user/edit&id=<?= (int)$row['id_barang']; ?>" class="btn btn-edit">Ubah</a>
                        <a href="index.php?page=user/delete&id=<?= (int)$row['id_barang']; ?>" class="btn btn-delete" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" style="text-align:center;">Belum ada data barang.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</section>
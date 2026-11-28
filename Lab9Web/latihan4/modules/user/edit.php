<?php
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$query = mysqli_query($conn, "SELECT * FROM data_barang WHERE id_barang = $id");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<p>Data tidak ditemukan.</p><a href='index.php?page=user/list'>Kembali</a>";
    return;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_barang  = (int) $_POST['id_barang'];
    $nama       = mysqli_real_escape_string($conn, $_POST['nama']);
    $kategori   = mysqli_real_escape_string($conn, $_POST['kategori']);
    $harga_jual = (int) $_POST['harga_jual'];
    $harga_beli = (int) $_POST['harga_beli'];
    $stok       = (int) $_POST['stok'];
    $gambar     = $data['gambar'];

    // Jika ada gambar baru diunggah, ganti gambar lama
    if (isset($_FILES['file_gambar']) && $_FILES['file_gambar']['error'] === 0) {
        $filename = str_replace(' ', '_', $_FILES['file_gambar']['name']);
        $targetDir = __DIR__ . '/../../gambar/';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        if (move_uploaded_file($_FILES['file_gambar']['tmp_name'], $targetDir . $filename)) {
            $gambar = $filename;
        }
    }

    $sql = "UPDATE data_barang SET 
            nama = '$nama', 
            kategori = '$kategori', 
            harga_jual = $harga_jual, 
            harga_beli = $harga_beli, 
            stok = $stok, 
            gambar = '$gambar' 
            WHERE id_barang = $id_barang";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php?page=user/list");
        exit;
    } else {
        echo "<p class='alert-error'>Gagal mengubah data: " . e(mysqli_error($conn)) . "</p>";
    }
}
?>

<section class="content">
    <h2>Ubah Barang</h2>
    <form method="post" action="index.php?page=user/edit&id=<?= (int)$data['id_barang']; ?>" enctype="multipart/form-data" class="form-modular">
        <input type="hidden" name="id_barang" value="<?= (int)$data['id_barang']; ?>">

        <div class="form-group">
            <label>Nama Barang</label>
            <input type="text" name="nama" value="<?= e($data['nama']); ?>" required>
        </div>
        <div class="form-group">
            <label>Kategori</label>
            <select name="kategori">
                <option value="Komputer" <?= $data['kategori'] === 'Komputer' ? 'selected' : ''; ?>>Komputer</option>
                <option value="Elektronik" <?= $data['kategori'] === 'Elektronik' ? 'selected' : ''; ?>>Elektronik</option>
                <option value="Hand Phone" <?= $data['kategori'] === 'Hand Phone' ? 'selected' : ''; ?>>Hand Phone</option>
            </select>
        </div>
        <div class="form-group">
            <label>Harga Jual</label>
            <input type="number" name="harga_jual" value="<?= (int)$data['harga_jual']; ?>" required>
        </div>
        <div class="form-group">
            <label>Harga Beli</label>
            <input type="number" name="harga_beli" value="<?= (int)$data['harga_beli']; ?>" required>
        </div>
        <div class="form-group">
            <label>Stok</label>
            <input type="number" name="stok" value="<?= (int)$data['stok']; ?>" required>
        </div>
        <div class="form-group">
            <label>File Gambar (Kosongkan jika tidak diubah)</label>
            <input type="file" name="file_gambar" accept="image/*">
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="index.php?page=user/list" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</section>
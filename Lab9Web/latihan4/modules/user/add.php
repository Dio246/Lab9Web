<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama       = mysqli_real_escape_string($conn, $_POST['nama']);
    $kategori   = mysqli_real_escape_string($conn, $_POST['kategori']);
    $harga_jual = (int) $_POST['harga_jual'];
    $harga_beli = (int) $_POST['harga_beli'];
    $stok       = (int) $_POST['stok'];
    $gambar     = '';

    // Proses upload gambar jika user memilih file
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

    $sql = "INSERT INTO data_barang (nama, kategori, harga_jual, harga_beli, stok, gambar) 
            VALUES ('$nama', '$kategori', $harga_jual, $harga_beli, $stok, '$gambar')";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php?page=user/list");
        exit;
    } else {
        echo "<p class='alert-error'>Gagal menyimpan data: " . e(mysqli_error($conn)) . "</p>";
    }
}
?>

<section class="content">
    <h2>Tambah Barang</h2>
    <form method="post" action="index.php?page=user/add" enctype="multipart/form-data" class="form-modular">
        <div class="form-group">
            <label>Nama Barang</label>
            <input type="text" name="nama" required>
        </div>
        <div class="form-group">
            <label>Kategori</label>
            <select name="kategori">
                <option value="Komputer">Komputer</option>
                <option value="Elektronik">Elektronik</option>
                <option value="Hand Phone">Hand Phone</option>
            </select>
        </div>
        <div class="form-group">
            <label>Harga Jual</label>
            <input type="number" name="harga_jual" required>
        </div>
        <div class="form-group">
            <label>Harga Beli</label>
            <input type="number" name="harga_beli" required>
        </div>
        <div class="form-group">
            <label>Stok</label>
            <input type="number" name="stok" required>
        </div>
        <div class="form-group">
            <label>File Gambar</label>
            <input type="file" name="file_gambar" accept="image/*">
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="index.php?page=user/list" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</section>
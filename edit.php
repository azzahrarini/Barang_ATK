<?php

session_start();

require_once 'classes/Authorization.php';
require_once 'config/koneksi.php';
require_once 'classes/BarangATK.php';

Authorization::cekAdmin();

$koneksi = new Koneksi();
$barang = new BarangATK($koneksi);

$id = (int) ($_GET['id'] ?? 0);

$data = $barang->ambilData($id);

if (!$data) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['update'])) {

    $hasil = $barang->editData(
        $id,
        $_POST['kode'],
        $_POST['nama'],
        $_POST['kategori'],
        $_POST['harga'],
        $_POST['stok']
    );

    if ($hasil) {
        header("Location: index.php");
        exit;
    }

    $pesan = "Data gagal diperbarui!";
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <h2>Edit Barang</h2>

    <?php if (isset($pesan)) echo $pesan; ?>

    <form method="POST">

        <label>Kode Barang</label>
        <input type="text" name="kode"
        value="<?= htmlspecialchars($data['kode_barang']); ?>" required>

        <label>Nama Barang</label>
        <input type="text" name="nama"
        value="<?= htmlspecialchars($data['nama_barang']); ?>" required>

        <label>Kategori</label>
        <input type="text" name="kategori"
        value="<?= htmlspecialchars($data['kategori']); ?>" required>

        <label>Harga</label>
        <input type="number" name="harga"
        value="<?= $data['harga']; ?>" min="0" required>

        <label>Stok</label>
        <input type="number" name="stok"
        value="<?= $data['stok']; ?>" min="0" required>

        <button type="submit" name="update">Update</button>

        <a href="index.php" class="btn">Kembali</a>

    </form>

</div>

</body>
</html>
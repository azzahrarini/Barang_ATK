
<?php
session_start();

require_once 'classes/Authorization.php';
require_once 'config/koneksi.php';
require_once 'classes/BarangATK.php';

Authorization::cekLogin();

$koneksi = new Koneksi();
$barang = new BarangATK($koneksi);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $kode = $_POST['kode_barang'];
    $nama = $_POST['nama_barang'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

  $hasil = $barang->tambahData($kode, $nama, $kategori, $harga, $stok);

if ($hasil) {
    header("Location: index.php");
    exit;
} else {
    die("Gagal menambahkan barang. Periksa query database.");
}   
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <h2>Tambah Barang ATK</h2>

    <form method="POST">

        <label>Kode Barang</label>
        <input type="text" name="kode_barang" required>

        <label>Nama Barang</label>
        <input type="text" name="nama_barang" required>

        <label>Kategori</label>
        <input type="text" name="kategori" required>

        <label>Harga</label>
        <input type="number" name="harga" min="0" required>

        <label>Stok</label>
        <input type="number" name="stok" min="0" required>

        <button type="submit">Simpan</button>

        <a href="index.php" class="btn">Kembali</a>

    </form>

</div>

</body>
</html>

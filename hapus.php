
<?php
session_start();

require_once 'classes/Authorization.php';
require_once 'config/koneksi.php';
require_once 'classes/BarangATK.php';

Authorization::cekAdmin();

$koneksi = new Koneksi();
$barang = new BarangATK($koneksi);

if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    $barang->hapusData($id);
}

header("Location: index.php");
exit;


<?php
session_start();

require_once 'classes/Authorization.php';
require_once 'config/koneksi.php';
require_once 'classes/BarangATK.php';

Authorization::cekLogin();

$koneksi = new Koneksi();
$barang = new BarangATK($koneksi);

$data = $barang->tampilkanData();
$riwayat = $_SESSION['riwayat_aktivitas'] ?? [];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Barang ATK</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <h2>Inventaris Barang ATK</h2>

    <p>
        Selamat datang,
        <b><?= htmlspecialchars($_SESSION['nama']) ?></b>
    </p>

    <p>
        Hak akses:
        <b><?= htmlspecialchars($_SESSION['role']) ?></b>
    </p>

    <a href="logout.php" class="btn">Logout</a>
    <a href="tambah.php" class="btn">Tambah Barang</a>

    <table>
        <tr>
            <th>No</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>

            <?php if ($_SESSION['role'] === 'admin'): ?>
                <th>Aksi</th>
            <?php endif; ?>
        </tr>

        <?php $no = 1; ?>
        <?php while ($row = $data->fetch_assoc()): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['kode_barang']) ?></td>
            <td><?= htmlspecialchars($row['nama_barang']) ?></td>
            <td><?= htmlspecialchars($row['kategori']) ?></td>
            <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
            <td><?= $row['stok'] ?></td>

            <?php if ($_SESSION['role'] === 'admin'): ?>
            <td>
                <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
                <a href="hapus.php?id=<?= $row['id'] ?>"
                   onclick="return confirm('Yakin ingin menghapus barang ini?')">
                   Hapus
                </a>
            </td>
            <?php endif; ?>
        </tr>
        <?php endwhile; ?>

    </table>

    <h3>Riwayat Aktivitas</h3>

    <table>
        <tr>
            <th>No</th>
            <th>Aktivitas</th>
        </tr>

        <?php if (empty($riwayat)): ?>
        <tr>
            <td colspan="2">Belum ada aktivitas.</td>
        </tr>
        <?php else: ?>
            <?php foreach (array_reverse($riwayat) as $i => $aktivitas): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($aktivitas) ?></td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>

</div>

</body>
</html>

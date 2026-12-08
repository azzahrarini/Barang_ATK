
<?php
require_once 'classes/Barang.php';

$barang1 = new Barang("ATK001", "Buku", "Alat Tulis", 5000, 10);
$barang2 = new Barang("ATK002", "Pulpen", "Alat Tulis", 3000, 20);

$barang1->catatAktivitas("Menambahkan Buku");
$barang1->catatAktivitas("Mengubah stok Buku");

$barang2->catatAktivitas("Menambahkan Pulpen");

echo "<h3>Riwayat Barang 1</h3>";
foreach ($barang1->tampilkanRiwayatAktivitas() as $aktivitas) {
    echo $aktivitas . "<br>";
}

echo "<h3>Riwayat Barang 2</h3>";
foreach ($barang2->tampilkanRiwayatAktivitas() as $aktivitas) {
    echo $aktivitas . "<br>";
}

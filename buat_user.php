<?php

require_once 'config/koneksi.php';

$koneksi = new Koneksi();
$db = $koneksi->getConnection();

$users = [
    ['Administrator', 'admin', 'admin123', 'admin'],
    ['Petugas ATK', 'petugas', 'petugas123', 'petugas']
];

foreach ($users as $user) {
    $nama = $user[0];
    $username = $user[1];
    $password = password_hash($user[2], PASSWORD_DEFAULT);
    $role = $user[3];

    $stmt = $db->prepare(
        "INSERT INTO users (nama, username, password, role)
         VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param("ssss", $nama, $username, $password, $role);
    $stmt->execute();
}

echo "Akun berhasil dibuat!";
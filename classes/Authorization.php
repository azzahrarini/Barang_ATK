
<?php

class Authorization {

    // Memeriksa apakah pengguna sudah login
    public static function cekLogin() {
        if (!isset($_SESSION['id'])) {
            header("Location: login.php");
            exit;
        }
    }

    // Memeriksa hak akses admin
    public static function cekAdmin() {
        self::cekLogin();

        if ($_SESSION['role'] !== 'admin') {
            header("Location: index.php");
            exit;
        }
    }

    // Memeriksa hak akses petugas
    public static function cekPetugas() {
        self::cekLogin();

        if ($_SESSION['role'] !== 'petugas') {
            header("Location: index.php");
            exit;
        }
    }
}

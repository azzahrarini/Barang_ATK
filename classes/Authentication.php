<?php

class Authentication {

    private $db;

    public function __construct($koneksi) {
        $this->db = $koneksi->getConnection();
    }

    public function login($username, $password) {
        $sql = "SELECT * FROM users WHERE username = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            session_start();

            $_SESSION['id'] = $user['id'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['role'] = $user['role'];

            return true;
        }

        return false;
    }

    public function logout() {
        session_start();
        session_unset();
        session_destroy();
    }
}
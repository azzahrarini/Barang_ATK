
<?php

trait MencatatAktivitas {

    private array $riwayatAktivitas = [];

    public function catatAktivitas($aktivitas) {
        $this->riwayatAktivitas[] = $aktivitas;

        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION['riwayat_aktivitas'][] = $aktivitas;
        }
    }

    public function tampilkanRiwayatAktivitas() {
        return $this->riwayatAktivitas;
    }
}

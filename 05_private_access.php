<?php
// 05_private_access.php - Encapsulation melindungi property
namespace P10\PrivateAccess;

class Mahasiswa {
    private int $nilai = 85;

    public function getNilai(): int {
        return $this->nilai;
    }
}

$objek = new Mahasiswa();
echo "Nilai: " . $objek->getNilai() . "<br>\n";

// Akses langsung $objek->nilai akan menghasilkan Fatal error: Cannot access private property Mahasiswa::$nilai

<?php
// 01_class_biasa.php - Mengingat inheritance dan overriding
namespace P10\ClassBiasa;

class Kendaraan {
    public function berjalan(): void {
        echo "Kendaraan berjalan<br>\n";
    }
}

class Mobil extends Kendaraan {
    public function berjalan(): void {
        echo "Mobil berjalan<br>\n";
    }
}

$objek = new Mobil();
$objek->berjalan();

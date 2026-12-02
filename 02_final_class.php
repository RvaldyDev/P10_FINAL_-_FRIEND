<?php
// 02_final_class.php - Final Class (instansiasi boleh, pewarisan dilarang)
namespace P10\FinalClass;

final class Kendaraan {
    public function berjalan(): void {
        echo "Kendaraan berjalan<br>\n";
    }
}

$objek = new Kendaraan();
$objek->berjalan();

/*
 * Eksperimen pewarisan dilarang (Slide 7):
 * Jika menambahkan:
 *   class Mobil extends Kendaraan {}
 * PHP menghasilkan Fatal error: Class Mobil cannot extend final class Kendaraan.
 */

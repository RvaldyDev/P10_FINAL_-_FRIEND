<?php
// 03_final_method.php - Satu aturan tetap (final), satu perilaku fleksibel
namespace P10\FinalMethod;

class Mahasiswa {
    final public function peraturan(): void {
        echo "Wajib mengikuti ujian<br>\n";
    }

    public function kegiatan(): void {
        echo "Mengikuti perkuliahan<br>\n";
    }
}

class MahasiswaAktif extends Mahasiswa {
    public function kegiatan(): void {
        echo "Mengikuti organisasi<br>\n";
    }

    /*
     * Eksperimen overriding dilarang (Slide 10):
     * Jika menambahkan:
     *   public function peraturan() { echo "Tidak wajib mengikuti ujian"; }
     * PHP menghasilkan Fatal error: Cannot override final method Mahasiswa::peraturan().
     */
}

$objek = new MahasiswaAktif();
$objek->peraturan();
$objek->kegiatan();

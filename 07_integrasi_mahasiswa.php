<?php
// 07_integrasi_mahasiswa.php - Array objek, final method & final class, tanpa database
namespace P10\IntegrasiMahasiswa;

class Mahasiswa {
    private string $nim;
    private string $nama;
    protected int $ukt = 5000000;

    public function __construct(string $nim, string $nama) {
        $this->nim = $nim;
        $this->nama = $nama;
    }

    final public function getNim(): string {
        return $this->nim;
    }

    public function getNama(): string {
        return $this->nama;
    }

    public function hitungUKT(): int {
        return $this->ukt;
    }
}

class MahasiswaBeasiswa extends Mahasiswa {
    public function hitungUKT(): int {
        return (int) ($this->ukt * 0.6);
    }
}

final class LaporanMahasiswa {
    public function tampilkan(Mahasiswa $mhs): void {
        $ukt = number_format($mhs->hitungUKT(), 0, ',', '.');
        echo $mhs->getNim() . " " . $mhs->getNama() . ": Rp" . $ukt . "<br>\n";
    }
}

$data = [
    new Mahasiswa("001", "Andi"),
    new MahasiswaBeasiswa("002", "Siti"),
    new Mahasiswa("003", "Budi"),
];

$laporan = new LaporanMahasiswa();
foreach ($data as $mhs) {
    $laporan->tampilkan($mhs);
}

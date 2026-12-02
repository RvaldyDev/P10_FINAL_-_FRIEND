<?php
// 08_tugas_pegawai.php - Tugas Mandiri: Final getNip(), Override hitungGaji(), Final LaporanPegawai, Polymorphism
namespace P10\TugasPegawai;

class Pegawai {
    private string $nip;
    private string $nama;
    protected int $gajiPokok = 4000000;

    public function __construct(string $nip, string $nama) {
        $this->nip = $nip;
        $this->nama = $nama;
    }

    final public function getNip(): string {
        return $this->nip;
    }

    public function getNama(): string {
        return $this->nama;
    }

    public function hitungGaji(): int {
        return $this->gajiPokok;
    }
}

class PegawaiTetap extends Pegawai {
    private int $tunjangan = 1500000;

    public function hitungGaji(): int {
        return parent::hitungGaji() + $this->tunjangan;
    }
}

class PegawaiMagang extends Pegawai {
    public function hitungGaji(): int {
        return (int) ($this->gajiPokok * 0.5);
    }
}

final class LaporanPegawai {
    public function tampilkan(Pegawai $pegawai): void {
        $gaji = number_format($pegawai->hitungGaji(), 0, ',', '.');
        echo $pegawai->getNip() . " - " . $pegawai->getNama() . ": Rp" . $gaji . "<br>\n";
    }
}

$daftarPegawai = [
    new Pegawai("P001", "Andi"),
    new PegawaiTetap("P002", "Siti"),
    new PegawaiMagang("P003", "Budi"),
];

$laporan = new LaporanPegawai();
foreach ($daftarPegawai as $pegawai) {
    $laporan->tampilkan($pegawai);
}

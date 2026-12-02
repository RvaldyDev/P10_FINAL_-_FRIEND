<?php
// 06_friend_alternatif.php - Alternatif Friend dalam PHP menggunakan public getter
namespace P10\FriendAlternatif;

class Mahasiswa {
    private string $nama;
    private int $nilai;

    public function __construct(string $nama, int $nilai) {
        $this->nama = $nama;
        $this->nilai = $nilai;
    }

    public function getNama(): string {
        return $this->nama;
    }

    public function getNilai(): int {
        return $this->nilai;
    }
}

class Dosen {
    public function tampilkanNilai(Mahasiswa $mhs): void {
        echo "Mahasiswa: " . $mhs->getNama() . " | Nilai: " . $mhs->getNilai() . "<br>\n";
    }
}

$mhs = new Mahasiswa("Andi", 90);
$dosen = new Dosen();
$dosen->tampilkanNilai($mhs);

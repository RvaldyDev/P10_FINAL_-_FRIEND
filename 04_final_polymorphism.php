<?php
// 04_final_polymorphism.php - Final dan Polymorphism (+ Latihan class Sapi)
namespace P10\FinalPolymorphism;

class Hewan {
    final public function bernapas(): void {
        echo "Hewan membutuhkan oksigen. ";
    }

    public function suara(): void {
        echo "Suara hewan<br>\n";
    }
}

class Kucing extends Hewan {
    public function suara(): void {
        echo "Meong!<br>\n";
    }
}

class Anjing extends Hewan {
    public function suara(): void {
        echo "Guk guk!<br>\n";
    }
}

class Ayam extends Hewan {
    public function suara(): void {
        echo "Kukuruyuk!<br>\n";
    }
}

// Latihan Slide 12: Tambahkan class Sapi dengan suara Moooo! tanpa mengubah tampilkan()
class Sapi extends Hewan {
    public function suara(): void {
        echo "Moooo!<br>\n";
    }
}

function tampilkan(Hewan $objek): void {
    $objek->bernapas();
    $objek->suara();
}

tampilkan(new Kucing());
tampilkan(new Anjing());
tampilkan(new Ayam());
tampilkan(new Sapi());

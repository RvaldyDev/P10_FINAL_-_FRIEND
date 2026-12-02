# Final Keyword dan Alternatif Friend di PHP (PBO Pertemuan 10)

**Universitas Muhammadiyah Sukabumi**

## 🎯 Tujuan
Memahami dan mengimplementasikan penggunaan `final class`, `final method`, kombinasi `final` dengan `polymorphism`, `private access` (*encapsulation*), serta alternatif konsep `friend` di PHP menggunakan *public getter* dan *helper class* tanpa database.

## ⚙️ Kebutuhan
- **PHP 8+** (XAMPP — hanya **Apache** yang dijalankan atau via PHP CLI; MySQL tidak diperlukan)

## 🚀 Cara Menjalankan
1. Nyalakan **Apache** di XAMPP Control Panel (atau gunakan PHP CLI).
2. Pastikan folder proyek berada di `htdocs` (contoh: `D:\xampp\htdocs\P10_FINAL_&_FRIEND`).
3. Jalankan masing-masing file melalui browser `http://localhost/P10_FINAL_&_FRIEND/<nama_file>.php` atau via terminal `php <nama_file>.php`.

## 📁 Struktur Folder

```text
P10_FINAL_&_FRIEND/
├── 01_class_biasa.php
├── 02_final_class.php
├── 03_final_method.php
├── 04_final_polymorphism.php
├── 05_private_access.php
├── 06_friend_alternatif.php
├── 07_integrasi_mahasiswa.php
├── 08_tugas_pegawai.php
└── README.md
```

## 📄 Daftar File

| File | Fungsi |
| :--- | :--- |
| `01_class_biasa.php` | Mengingat *inheritance* dan *overriding* (`Kendaraan`, `Mobil::berjalan()`) |
| `02_final_class.php` | Penerapan `final class Kendaraan` (instansiasi boleh, pewarisan dilarang) |
| `03_final_method.php` | Penerapan `final public function peraturan()` pada `Mahasiswa` dan *override* `kegiatan()` di `MahasiswaAktif` |
| `04_final_polymorphism.php` | Kombinasi `final bernapas()` dan *polymorphism* `suara()` (`Hewan`, `Kucing`, `Anjing`, `Ayam`) |
| `05_private_access.php` | Perlindungan *property* `private int $nilai` dengan `getNilai()` |
| `06_friend_alternatif.php` | Alternatif `friend` di PHP melalui *public getter* (`Mahasiswa::getNama()`, `getNilai()`, diakses oleh `Dosen::tampilkanNilai()`) |
| `07_integrasi_mahasiswa.php` | Integrasi `final getNim()`, *override* `hitungUKT()` (`MahasiswaBeasiswa`), dan *array* objek tanpa database |
| `08_tugas_pegawai.php` | Tugas mandiri: `final getNip()`, *override* `hitungGaji()` (`PegawaiTetap`), `final` laporan pegawai, dan *polymorphism* |
| `README.md` | Petunjuk singkat penggunaan |

## 📝 Catatan
- PHP tidak memiliki keyword `friend` seperti C++, sehingga akses antar-class ke data `private` dilakukan melalui *public getter* (`getNilai()`, `getNama()`).
- Semua data pada skrip praktikum bersifat **simulasi / fiktif** dan berjalan langsung di memori tanpa database.


<p align="left">
  <a href="https://github.com/RvaldyDev">
    <img src="https://img.shields.io/badge/GitHub-RvaldyDev-181717?style=for-the-badge&logo=github&logoColor=white" alt="GitHub" />
  </a>
  <img src="https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP" />
  <img src="https://img.shields.io/badge/Environment-Laragon%20%2F%20XAMPP-007ACC?style=for-the-badge&logo=xampp&logoColor=white" alt="Environment" />
</p>

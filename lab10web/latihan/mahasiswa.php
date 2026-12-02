<?php
// Latihan 1: Class dan Object
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br><br>";
    }
}

$m1 = new Mahasiswa("2024001", "Andi", "Teknik Informatika");
$m2 = new Mahasiswa("2024002", "Budi", "Sistem Informasi");
$m3 = new Mahasiswa("2024003", "Citra", "Teknik Elektro");

echo "<h3>Data awal</h3>";
$m1->tampilkanData(); $m2->tampilkanData(); $m3->tampilkanData();

// Bukti independensi: hanya $m1 yang diubah.
$m1->ubahProgramStudi("Data Science");
echo "<h3>Setelah \$m1 diubah (m2 dan m3 tidak berubah)</h3>";
$m1->tampilkanData(); $m2->tampilkanData(); $m3->tampilkanData();

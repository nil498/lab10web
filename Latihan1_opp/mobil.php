
<?php

class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    // Constructor
    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    // Method menampilkan data mahasiswa
    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br>";
    }

    // Method mengubah program studi
    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

// Membuat tiga object mahasiswa
$mahasiswa1 = new Mahasiswa("231001", "Andi", "Informatika");
$mahasiswa2 = new Mahasiswa("231002", "Budi", "Sistem Informasi");
$mahasiswa3 = new Mahasiswa("231003", "Citra", "Teknik Komputer");

// Menampilkan data mahasiswa pertama
echo "<h3>Mahasiswa 1</h3>";
$mahasiswa1->tampilkanData();

// Menampilkan data mahasiswa kedua
echo "<h3>Mahasiswa 2</h3>";
$mahasiswa2->tampilkanData();

// Menampilkan data mahasiswa ketiga
echo "<h3>Mahasiswa 3</h3>";
$mahasiswa3->tampilkanData();

// Mengubah program studi mahasiswa pertama
$mahasiswa1->ubahProgramStudi("Sistem Informasi");

// Membuktikan object berbeda
echo "<hr>";
echo "<h3>Setelah Program Studi Mahasiswa 1 Diubah</h3>";

echo "<h4>Mahasiswa 1</h4>";
$mahasiswa1->tampilkanData();

echo "<h4>Mahasiswa 2</h4>";
$mahasiswa2->tampilkanData();

echo "<h4>Mahasiswa 3</h4>";
$mahasiswa3->tampilkanData();

?>

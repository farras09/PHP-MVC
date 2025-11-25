<?php

// class Mahasiswa
class Mahasiswa
{

    // Properti
    public $nama;
    public $nim;

    // Protected dan private properti (access modifiers)
    protected $jurusan;
    private $alamat;

    // Getter dan Setter untuk properti protected dan private (encapsulation)
    public function setJurusan($jurusan)
    {
        $this->jurusan = $jurusan;
    }
    public function getJurusan()
    {
        return $this->jurusan;
    }
    public function setAlamat($alamat)
    {
        $this->alamat = $alamat;
    }
    public function getAlamat()
    {
        return $this->alamat;
    }

    // Konstruktor
    public function __construct($nama = "", $nim = "")
    {
        $this->nama = $nama;
        $this->nim  = $nim;
    }

    // Destruktor
    public function __destruct()
    {
        echo "Objek Mahasiswa dengan nama " . $this->nama . " telah dihapus.";
    }
// Method
    public function kenalkanDiri()
    {
        return "Halo, nama saya " . $this->nama . " dan NIM saya adalah " . $this->nim . ".";
    }
}

class MahasiswaAktif extends Mahasiswa
{
    public function statusAktif()
    {
        return "Mahasiswa " . $this->nama . " sedang aktif kuliah.";
    }
}

// Objek dari class Mahasiswa
$mahasiswa1       = new Mahasiswa();
$mahasiswa1->nama = "Andi";
$mahasiswa1->nim  = "123456789";

echo $mahasiswa1->kenalkanDiri();
echo "<br>";

$mahasiswaAktif = new MahasiswaAktif("Budi", "987654321");  
$mahasiswaAktif->setJurusan("Informatika");
$mahasiswaAktif->setAlamat("Jl. Merdeka No. 10");
echo $mahasiswaAktif->kenalkanDiri();
echo "<br>";
echo $mahasiswaAktif->statusAktif();
echo "<br>";
echo "Jurusan: " . $mahasiswaAktif->getJurusan();
echo "<br>";
echo "Alamat: " . $mahasiswaAktif->getAlamat();
echo "<br>";


<?php

// kelas MahasiswaKelas
// rancangan data Mahasiswa
class MahasiswaKelas {
    // properti
    // enkapsulasi
    public $nama;
    public $nim;
    public $jenisKelamin;
    public $jurusan;
    private $nomorHp; // properti
    private $alamat;

    // getter dan setter untuk mengakses properti private
    public function setNomorHp($nomorHp){
        $this->nomorHp = $nomorHp;
    }

    public function getNomorHp(){
        return $this->nomorHp;
    }

    // method
    public function absen(){
        return "Mahasiswa $this->nama absen jam 7.00 WIB";
    }
    public function isi_krs($sks){
        return "Saya mengisi ".$sks." SKS pada semester ini";
    }
    public function bayar_kuliah($ukt){
            return "uang kuliah saya : ".($ukt);
    }

    // konstruktor
    public function __construct($nama = "", $nim= "",$jenisKelamin=""){
        $this->nama=$nama;
        $this->nim=$nim;
        $this->jenisKelamin=$jenisKelamin;
    }

    // destruktor
    public function __destruct(){
        return "Objek dihancurkan";
    }
}

// inheritance
//  pewarisan kelas
class MahasiswaAktif extends MahasiswaKelas {
    public function statusAktif(){
        return "statusnya aktif kuliah";
    }
}

$mahasiswaAktif = new MahasiswaAktif();
$mahasiswaAktif->nama = "Farras";
echo $mahasiswaAktif->nama ." " . $mahasiswaAktif->statusAktif();
echo "<br>";

// Objek
// bentuk jadi dari rancangan kelas yang sudah kita buat
$mahasiswaKonstruktor = new MahasiswaKelas("Sugeng", "12345678", "Laki-laki");
echo $mahasiswaKonstruktor->nama . "<br>";

$mahasiswa1 = new MahasiswaKelas(); //objek / instance object
$mahasiswa1->nama = "Asep";
$mahasiswa1->nim = "123456789";
$mahasiswa1->jenisKelamin= "Laki-Laki";
$mahasiswa1->jurusan = "Teknik Informatika";
$mahasiswa1->setNomorHp("0123456789");

echo $mahasiswa1->nama ."<br>";
echo $mahasiswa1->nim ."<br>";

echo $mahasiswa1->absen() ."<br>";
echo $mahasiswa1->bayar_kuliah(3000000) ."<br>";
echo $mahasiswa1->isi_krs(24) ."<br>";
http://localhost/PHP-MVC/MahasiswaKelas.php
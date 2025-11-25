<?php

require_once 'Model/Mahasiswa.php';

class MahasiswaController {
    public function index(){
        $model = new Mahasiswa();
        $data = $model->getAll();
        require_once 'View/Mahasiswa/index.php';
    }

    // public function detail(){
    //     if(isset($_GET['nim'])){
    //         $nim = $_GET['nim'];
    //         $model = new Mahasiswa();
    //         $allData = $model->getAll();
    //         $detailData = null;
    //         foreach($allData as $mhs){
    //             if($mhs['nim'] == $nim){
    //                 $detailData = $mhs;
    //                 break;
    //             }
    //         }
    //         if($detailData){
    //             require_once 'View/Mahasiswa/detail.php';
    //         } else {
    //             echo "Mahasiswa dengan NIM $nim tidak ditemukan.";
    //         }
    //     } else {
    //         echo "NIM tidak disediakan.";
    //     }
    // }
}
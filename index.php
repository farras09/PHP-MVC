<?php
require_once 'Controller/MahasiswaController.php';
require_once 'Controller/JurusanController.php';
// $mahasiswaController= new MahasiswaController();
// $mahasiswaController->index();
http://localhost/PHP-MVC/


// dapatkan aksi dan controller dari URL
$controller = isset($_GET['controller']) ? $_GET['controller'] : 'mahasiswa';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

// routing setting ke masing-masing controller
switch($controller) {
    case 'mahasiswa':
        $mahasiswaController = new MahasiswaController();
        if(method_exists($mahasiswaController, $action)) {
            $mahasiswaController->$action();
        }
        break;
    
    case 'jurusan':
        $jurusanController = new JurusanController();
        if(method_exists($jurusanController, $action)) {
            $jurusanController->$action();
        }
        break;
    
    default:
        echo "404 - Controller not found";
        break;
}
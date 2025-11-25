<?php

require_once 'Model/Jurusan.php';

class JurusanController {
    public function index(){
        $model = new Jurusan();
        $data = $model->getAll();
        require_once 'View/Jurusan/index.php';
    }
}
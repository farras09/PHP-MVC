<?php
require_once 'config/database.php';
class Jurusan
{
    public function getAll()
    {
        return [
            [
                'nama' => 'Teknik Informatika',
                'kode' => 'TI',
            ],
            [
                'nama' => 'Sistem Informasi',
                'kode' => 'SI',
            ],
        ];
    }

   
}

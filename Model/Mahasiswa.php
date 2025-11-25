<?php
require_once 'config/database.php';
class Mahasiswa
{

    private $db;
    public function __construct()
    {
        $this->db = new Database();
    }   
    public function getAll()
    {
        // return [
        //     ['nama'   => 'Budi',
        //         'nim'     => '123456789',
        //         'jurusan' => 'Informatika'],
        //     ['nama'   => 'Andi',
        //         'nim'     => '987654321',
        //         'jurusan' => 'Sistem Informasi'],
        //     ['nama'   => 'Siti',
        //         'nim'     => '456789123',
        //         'jurusan' => 'Teknik Informatika'],
        // ];
          $sql    = "SELECT * FROM mahasiswa";
        $result = $this->db->conn->query($sql);

        $data = [];

        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        return $data;
    }
}

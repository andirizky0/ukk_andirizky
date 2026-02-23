<?php
require_once __DIR__ . '/../models/m_pengembalian.php';

class c_pengembalian {

    private $db;
    private $model;

    public function __construct() {
        // buat objek koneksi
        $this->db = new m_koneksi();

        // kirim koneksi ke model
        $this->model = new m_pengembalian($this->db);
    }

    // tampil data
    public function index() {
        return $this->model->getAll();
    }

    // handle aksi (hapus)
    public function handleAksi() {
        if (isset($_GET['hapus'])) {
            $this->model->hapus($_GET['hapus']);
            header("Location: pengembalian.php");
            exit;
        }
    }
}
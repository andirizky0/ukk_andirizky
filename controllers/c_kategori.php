<?php
include_once __DIR__ . '/../models/m_kategori.php';
include_once __DIR__ . '/../models/m_koneksi.php';

class c_kategori {

    private $model;

    public function __construct() {
        $db = new m_koneksi();
        $this->model = new m_kategori($db->koneksi);
    }

    public function index() {
        return $this->model->getAll();
    }

    public function getById($id) {
        return $this->model->getById($id);
    }

    public function handleAksi() {

        // 🔥 TAMBAH
        if (isset($_POST['tambah'])) {
            $this->model->tambah($_POST['nama_kategori']);
            header("Location: tampil_data_kategori.php");
            exit;
        }

        // UPDATE
        if (isset($_POST['update'])) {
            $this->model->update(
                $_POST['id_kategori'],
                $_POST['nama_kategori']
            );
            header("Location: tampil_data_kategori.php");
            exit;
        }

        // HAPUS
        if (isset($_GET['hapus'])) {
            $this->model->hapus($_GET['hapus']);
            header("Location: tampil_data_kategori.php");
            exit;
        }
    }
}
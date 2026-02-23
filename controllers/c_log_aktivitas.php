<?php
include_once __DIR__ . '/../models/m_log_aktivitas.php';

class c_log_aktivitas {

    private $model;

    public function __construct($koneksi_obj) {
        $this->model = new m_log_aktivitas($koneksi_obj);
    }

    public function index() {
        return $this->model->getAll();
    }

    public function tambah($id_user, $aktivitas) {
        return $this->model->insert($id_user, $aktivitas);
    }
}
?>
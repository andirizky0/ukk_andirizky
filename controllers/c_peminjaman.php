<?php
include_once __DIR__ . '/../models/m_peminjaman.php';

class c_peminjaman {
    private $model;

    public function __construct() {
        $this->model = new m_peminjaman();
    }

    // Tampilkan semua peminjaman
    public function index() {
        return $this->model->getAll();
    }

    // Tambah peminjaman
    public function tambah($data) {
        unset($data['simpan']);
        $result = $this->model->insert(
            $data['id_user'],
            $data['id_alat'],
            $data['tanggal_pinjam'],
            $data['jumlah'],
            $data['keterangan']
        );

        if (!$result) {
            throw new Exception("Gagal menambah peminjaman!");
        }
        return $result;
    }

    // EDIT peminjaman
    public function edit($id, $data) {
        unset($data['update']);
        $result = $this->model->update($id, $data);
        if (!$result) {
            throw new Exception("Gagal mengupdate peminjaman dengan ID $id!");
        }
        return $result;
    }

    // Hapus peminjaman
    public function hapus($id) {
        $result = $this->model->delete($id);
        if (!$result) {
            throw new Exception("Gagal menghapus peminjaman dengan ID $id!");
        }
        return $result;
    }

    // Ambil data berdasarkan ID
    public function getById($id) {
        $data = $this->model->getById($id);
        if (!$data) {
            throw new Exception("Data peminjaman dengan ID $id tidak ditemukan!");
        }
        return $data;
    }
}
?>
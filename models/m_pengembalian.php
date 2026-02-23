<?php
require_once __DIR__ . '/m_koneksi.php';
class m_pengembalian {

    private $conn;

    public function __construct($db) {
        // ambil koneksi dari m_koneksi
        $this->conn = $db->koneksi;
    }

    // ambil semua data pengembalian
    public function getAll() {
        $sql = "SELECT * FROM pengembalian ORDER BY id_pengembalian DESC";
        return mysqli_query($this->conn, $sql);
    }

    // hapus data
    public function hapus($id) {
        $sql = "DELETE FROM pengembalian WHERE id_pengembalian = '$id'";
        return mysqli_query($this->conn, $sql);
    }
}
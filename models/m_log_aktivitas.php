<?php
class m_log_aktivitas {

    private $conn;
    private $table = "log_aktivitas";

    public function __construct($koneksi_obj) {
        // ambil properti koneksi dari object m_koneksi
        $this->conn = $koneksi_obj->koneksi;
    }

    // Ambil semua log aktivitas
    public function getAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY tanggal_aktivitas DESC";
        return mysqli_query($this->conn, $query);
    }

    // Tambah log aktivitas
    public function insert($id_user, $aktivitas) {
        $id_user = mysqli_real_escape_string($this->conn, $id_user);
        $aktivitas = mysqli_real_escape_string($this->conn, $aktivitas);
        $tanggal = date('Y-m-d H:i:s');

        $query = "INSERT INTO " . $this->table . " (id_user, aktivitas, tanggal_aktivitas) 
                  VALUES ('$id_user', '$aktivitas', '$tanggal')";
        return mysqli_query($this->conn, $query);
    }
}
?>
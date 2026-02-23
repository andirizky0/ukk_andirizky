<?php
include_once __DIR__ . '/m_koneksi.php';

class m_peminjaman {
    private $koneksi;

    public function __construct() {
        $db = new m_koneksi();
        $this->koneksi = $db->koneksi;
    }

    // Ambil semua data peminjaman
    public function getAll() {
        $sql = "SELECT * FROM peminjaman";
        $stmt = $this->koneksi->prepare($sql);
        if (!$stmt) die("Prepare failed getAll: (" . $this->koneksi->errno . ") " . $this->koneksi->error);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Ambil data berdasarkan ID
    public function getById($id) {
        $sql = "SELECT * FROM peminjaman WHERE id_peminjaman = ?";
        $stmt = $this->koneksi->prepare($sql);
        if (!$stmt) die("Prepare failed getById: (" . $this->koneksi->errno . ") " . $this->koneksi->error);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // Tambah data peminjaman
    public function insert($nama_peminjam, $nama_alat, $tanggal_pinjam, $jumlah, $keterangan) {
        $sql = "INSERT INTO peminjaman (nama_peminjam, nama_alat, tanggal_pinjam, jumlah, keterangan, created_at, update_at) 
                VALUES (?, ?, ?, ?, ?, NOW(), NOW())";
        $stmt = $this->koneksi->prepare($sql);
        if (!$stmt) die("Prepare failed insert: (" . $this->koneksi->errno . ") " . $this->koneksi->error);
        $stmt->bind_param("sssis", $nama_peminjam, $nama_alat, $tanggal_pinjam, $jumlah, $keterangan);
        return $stmt->execute();
    }

    // Update data peminjaman
    public function update($id, $data) {
    $sql = "UPDATE peminjaman SET 
                nama_peminjam = ?,
                nama_alat = ?,
                tanggal_pinjam = ?,
                jumlah = ?,
                keterangan = ?,
                updated_at = NOW()
            WHERE id_peminjaman = ?";
    $stmt = $this->koneksi->prepare($sql);
    if (!$stmt) die("Prepare failed update: (" . $this->koneksi->errno . ") " . $this->koneksi->error);
    $stmt->bind_param(
        "sssisi",
        $data['nama_peminjam'],
        $data['nama_alat'],
        $data['tanggal_pinjam'],
        $data['jumlah'],
        $data['keterangan'],
        $id
    );
    return $stmt->execute();
}

    // Hapus data peminjaman
    public function delete($id) {
        $sql = "DELETE FROM peminjaman WHERE id_peminjaman = ?";
        $stmt = $this->koneksi->prepare($sql);
        if (!$stmt) die("Prepare failed delete: (" . $this->koneksi->errno . ") " . $this->koneksi->error);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>
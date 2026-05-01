<?php
class Database {
    public $db;
    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $database = "padel_tenis_db";

    public function __construct() {
    $this->db = new mysqli($this->host, $this->username, $this->password, $this->database);
    
        if ($this->db->connect_error) {
            die("Detail error: " . $this->db->connect_error);
        }

        $this->createTable();
    }

    public function __destruct() {
        $this->db->close();
    }

    private function createTable() {
        $sql = "CREATE TABLE IF NOT EXISTS produk (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            nama_produk VARCHAR(150) NOT NULL,
            kategori ENUM('Padel','Tenis','Pakaian') NOT NULL,
            harga DECIMAL(12,0) NOT NULL,
            stok INT(5) NOT NULL DEFAULT 0,
            deskripsi TEXT
        )";
    $this->db->query($sql);
}

    public function insertProduk($nama_produk, $kategori, $harga, $stok, $deskripsi) {
        $stmt = $this->db->prepare("INSERT INTO produk (nama_produk, kategori, harga, stok, deskripsi) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdis", $nama_produk, $kategori, $harga, $stok, $deskripsi);
        return $stmt->execute();
    }

    public function getAllProduk() {
        $data = [];
        $result = $this->db->query("SELECT * FROM produk ORDER BY id DESC");
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }

    public function getProduk($id) {
        $stmt = $this->db->prepare("SELECT * FROM produk WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function updateProduk($id, $nama_produk, $kategori, $harga, $stok, $deskripsi) {
        $stmt = $this->db->prepare("UPDATE produk SET nama_produk=?, kategori=?, harga=?, stok=?, deskripsi=? WHERE id=?");
        $stmt->bind_param("ssdisi", $nama_produk, $kategori, $harga, $stok, $deskripsi, $id);
        return $stmt->execute();
    }

    public function deleteProduk($id) {
        $stmt = $this->db->prepare("DELETE FROM produk WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
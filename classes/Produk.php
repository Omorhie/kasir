<?php
require_once __DIR__ . '/../config/Database.php';

class Produk {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll() {
        return $this->db->query("SELECT * FROM produk");
    }

    public function add($nama, $harga, $stok) {
        $stmt = $this->db->prepare("INSERT INTO produk (NamaProduk, Harga, Stok) VALUES (?, ?, ?)");
        $stmt->bind_param("sdi", $nama, $harga, $stok);
        return $stmt->execute();
    }

    public function update($id, $nama, $harga, $stok) {
        $stmt = $this->db->prepare("UPDATE produk SET NamaProduk=?, Harga=?, Stok=? WHERE ProdukID=?");
        $stmt->bind_param("sdii", $nama, $harga, $stok, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM produk WHERE ProdukID=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}

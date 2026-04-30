<?php
class Livre {
    private $conn;
    private $table = "livres";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function ajouter($titre, $auteur, $quantite) {
        $sql = "INSERT INTO $this->table (titre, auteur, quantite) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$titre, $auteur, $quantite]);
    }

    public function lire() {
        $sql = "SELECT * FROM $this->table";
        return $this->conn->query($sql);
    }

    public function diminuerStock($id) {
        $sql = "UPDATE $this->table SET quantite = quantite - 1 WHERE id = ? AND quantite > 0";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function augmenterStock($id) {
        $sql = "UPDATE $this->table SET quantite = quantite + 1 WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$id]);
    }
}
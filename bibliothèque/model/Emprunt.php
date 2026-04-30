<?php
class Emprunt {
    private $conn;
    private $table = "emprunts";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function emprunter($livre_id, $nom) {
        $sql = "INSERT INTO $this->table (livre_id, nom_emprunteur) VALUES (?, ?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$livre_id, $nom]);
    }

    public function retourner($id) {
        $sql = "UPDATE $this->table SET date_retour = NOW() WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function lire() {
        $sql = "SELECT e.*, l.titre 
                FROM $this->table e
                JOIN livres l ON e.livre_id = l.id";
        return $this->conn->query($sql);
    }
}
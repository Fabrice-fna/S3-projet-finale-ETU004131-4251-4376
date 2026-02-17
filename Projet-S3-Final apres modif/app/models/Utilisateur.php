<?php
require_once __DIR__ . '/Database.php';

class Utilisateur {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function exists($nom) {
        $nom = trim($nom);
        $result = $this->db->query("SELECT id FROM utilisateurs WHERE nom = :nom", ['nom' => $nom]);
        return count($result) > 0;
    }
    
    public function getByNom($nom) {
        $nom = trim($nom);
        return $this->db->queryOne("SELECT * FROM utilisateurs WHERE nom = :nom", ['nom' => $nom]);
    }
    
    public function create($nom) {
        $nom = trim($nom);
        $this->db->prepare("INSERT INTO utilisateurs (nom) VALUES (:nom)", ['nom' => $nom]);
        return $this->db->lastInsertId();
    }
    
    public function getById($id) {
        return $this->db->queryOne("SELECT * FROM utilisateurs WHERE id = :id", ['id' => $id]);
    }
}

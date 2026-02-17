<?php
class Ville {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Obtenir toutes les villes
     */
    public function getAll() {
        // Inclure la région pour permettre un affichage/filtrage statique côté interface
        $sql = "SELECT v.*, r.nom AS region_nom
                FROM villes v
                LEFT JOIN regions r ON v.region_id = r.id
                ORDER BY r.nom ASC, v.nom ASC";
        return $this->db->query($sql);
    }

    /**
     * Obtenir les villes d'une région
     */
    public function getByRegion($regionId) {
        $sql = "SELECT v.*, r.nom AS region_nom
                FROM villes v
                LEFT JOIN regions r ON v.region_id = r.id
                WHERE v.region_id = :region_id
                ORDER BY v.nom ASC";
        return $this->db->query($sql, ['region_id' => $regionId]);
    }
    
    /**
     * Obtenir une ville par ID
     */
    public function getById($id) {
        $sql = "SELECT * FROM villes WHERE id = :id";
        return $this->db->queryOne($sql, ['id' => $id]);
    }
    
    /**
     * Créer une nouvelle ville
     */
    public function create($nom, $description = '') {
        // Note: région optionnelle (region_id) si le formulaire l'envoie
        $sql = "INSERT INTO villes (nom, region_id, description) VALUES (:nom, :region_id, :description)";
        $this->db->prepare($sql, [
            'nom' => trim($nom),
            'region_id' => null,
            'description' => trim($description)
        ]);
        return $this->db->lastInsertId();
    }
    
    /**
     * Mettre à jour une ville
     */
    public function update($id, $nom, $description = '') {
        $sql = "UPDATE villes SET nom = :nom, description = :description WHERE id = :id";
        return $this->db->prepare($sql, [
            'id' => $id,
            'nom' => trim($nom),
            'description' => trim($description)
        ]);
    }
    
    /**
     * Supprimer une ville
     */
    public function delete($id) {
        $sql = "DELETE FROM villes WHERE id = :id";
        return $this->db->prepare($sql, ['id' => $id]);
    }
    
    /**
     * Rechercher des villes par nom
     */
    public function search($term) {
        $sql = "SELECT * FROM villes WHERE nom LIKE :term ORDER BY nom ASC";
        return $this->db->query($sql, ['term' => '%' . trim($term) . '%']);
    }
    
    /**
     * Vérifier si une ville existe
     */
    public function exists($nom, $excludeId = null) {
        if ($excludeId) {
            $sql = "SELECT COUNT(*) as count FROM villes WHERE nom = ? AND id != ?";
            $result = $this->db->queryOne($sql, [trim($nom), $excludeId]);
        } else {
            $sql = "SELECT COUNT(*) as count FROM villes WHERE nom = ?";
            $result = $this->db->queryOne($sql, [trim($nom)]);
        }
        return $result['count'] > 0;
    }
    
    /**
     * Obtenir les statistiques d'une ville
     */
    public function getStats($villeId) {
        $sql = "SELECT 
                    COUNT(DISTINCT b.id) as total_besoins,
                    SUM(b.quantite_requise) as total_requis,
                    SUM(b.quantite_attribuee) as total_attribue
                FROM besoins b 
                WHERE b.ville_id = :ville_id";
        return $this->db->queryOne($sql, ['ville_id' => $villeId]);
    }
}

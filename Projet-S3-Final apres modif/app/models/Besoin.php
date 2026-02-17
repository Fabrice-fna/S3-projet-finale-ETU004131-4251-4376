<?php
class Besoin {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    // Get database instance for custom queries
    public function getDb() {
        return $this->db;
    }
    
    public function getInitiaux() {
        $sql = "SELECT b.*, v.nom as ville_nom, tb.nom as type_nom, tb.categorie, tb.unite, tb.prix_unitaire
                FROM besoins b
                JOIN villes v ON b.ville_id = v.id
                JOIN types_besoins tb ON b.type_besoin_id = tb.id
                WHERE b.is_initial = 1
                ORDER BY v.nom, tb.nom";
        return $this->db->query($sql);
    }
    
    public function updateQuantiteInitiale($id, $quantite) {
        $sql = "UPDATE besoins SET quantite_requise = :quantite WHERE id = :id AND is_initial = 1";
        return $this->db->prepare($sql, ['id' => $id, 'quantite' => $quantite]);
    }
    
    public function getAll() {
        $sql = "SELECT b.*, v.nom as ville_nom, tb.nom as type_nom, tb.categorie, tb.unite, 
                       v.region_id as region_id, r.nom as region_nom,
                       (b.quantite_requise * COALESCE(b.prix_unitaire, tb.prix_unitaire, 0)) as montant_total_requis,
                       (b.quantite_attribuee * COALESCE(b.prix_unitaire, tb.prix_unitaire, 0)) as montant_total_attribue
                FROM besoins b
                JOIN villes v ON b.ville_id = v.id
                LEFT JOIN regions r ON v.region_id = r.id
                JOIN types_besoins tb ON b.type_besoin_id = tb.id
                ORDER BY v.nom, tb.categorie, tb.nom";
        return $this->db->query($sql);
    }
    
    public function getByVille($villeId) {
        $sql = "SELECT b.*, tb.nom as type_nom, tb.categorie, tb.unite,
                       (b.quantite_requise * COALESCE(b.prix_unitaire, tb.prix_unitaire, 0)) as montant_total_requis,
                       (b.quantite_attribuee * COALESCE(b.prix_unitaire, tb.prix_unitaire, 0)) as montant_total_attribue
                FROM besoins b
                JOIN types_besoins tb ON b.type_besoin_id = tb.id
                WHERE b.ville_id = :ville_id
                ORDER BY tb.categorie, tb.nom";
        return $this->db->query($sql, ['ville_id' => $villeId]);
    }
    
    public function getById($id) {
        $sql = "SELECT b.*, v.nom as ville_nom, tb.nom as type_nom, tb.categorie, tb.unite,
                       (b.quantite_requise * COALESCE(b.prix_unitaire, tb.prix_unitaire, 0)) as montant_total_requis,
                       (b.quantite_attribuee * COALESCE(b.prix_unitaire, tb.prix_unitaire, 0)) as montant_total_attribue
                FROM besoins b
                JOIN villes v ON b.ville_id = v.id
                JOIN types_besoins tb ON b.type_besoin_id = tb.id
                WHERE b.id = :id";
        return $this->db->queryOne($sql, ['id' => $id]);
    }
    
    public function getUnsatisfied() {
        $sql = "SELECT b.*, v.nom as ville_nom, tb.nom as type_nom, tb.categorie, tb.unite,
                       v.region_id as region_id, r.nom as region_nom,
                       (b.quantite_requise - b.quantite_attribuee) as reste,
                       ((b.quantite_requise - b.quantite_attribuee) * COALESCE(b.prix_unitaire, tb.prix_unitaire, 0)) as reste_montant
                FROM besoins b
                JOIN villes v ON b.ville_id = v.id
                LEFT JOIN regions r ON v.region_id = r.id
                JOIN types_besoins tb ON b.type_besoin_id = tb.id
                WHERE b.quantite_requise > b.quantite_attribuee
                ORDER BY v.nom, tb.categorie, tb.nom";
        return $this->db->query($sql);
    }
    
    public function upsert($villeId, $typeBenefinId, $quantite, $description = '', $prixUnitaire = null) {
        // Prix unitaire: personnalisé si fourni, sinon comes de types_besoins (sauf argent)
        $type = $this->getTypeById($typeBenefinId);
        $prix = null;
        
        if ($type && ($type['categorie'] ?? '') !== 'argent') {
            // Si un prix personnalisé est fourni et est positif, l'utiliser
            if ($prixUnitaire !== null && floatval($prixUnitaire) > 0) {
                $prix = floatval($prixUnitaire);
            } else {
                // Sinon utiliser le prix par défaut de types_besoins
                $prix = isset($type['prix_unitaire']) ? floatval($type['prix_unitaire']) : null;
            }
        }
        // Pour argent, $prix reste null

        $sql = "SELECT id FROM besoins WHERE ville_id = :ville_id AND type_besoin_id = :type_id";
        $existing = $this->db->queryOne($sql, [
            'ville_id' => $villeId,
            'type_id' => $typeBenefinId
        ]);
        
        if ($existing) {
            $sql = "UPDATE besoins 
                    SET quantite_requise = :quantite, description = :description, prix_unitaire = :prix_unitaire 
                    WHERE id = :id";
            $this->db->prepare($sql, [
                'quantite' => $quantite,
                'description' => $description,
                'prix_unitaire' => $prix,
                'id' => $existing['id']
            ]);
            return $existing['id'];
        } else {
            $sql = "INSERT INTO besoins (ville_id, type_besoin_id, quantite_requise, description, prix_unitaire) 
                    VALUES (:ville_id, :type_id, :quantite, :description, :prix_unitaire)";
            $this->db->prepare($sql, [
                'ville_id' => $villeId,
                'type_id' => $typeBenefinId,
                'quantite' => $quantite,
                'description' => $description,
                'prix_unitaire' => $prix
            ]);
            return $this->db->lastInsertId();
        }
    }
    
    public function update($id, $quantite, $description = '', $prixUnitaire = null) {
        // Prix unitaire: personnalisé si fourni, sinon comes de types_besoins (sauf argent)
        $besoin = $this->getById($id);
        $type = $besoin ? $this->getTypeById($besoin['type_besoin_id']) : null;
        $prix = null;
        
        if ($type && ($type['categorie'] ?? '') !== 'argent') {
            // Si un prix personnalisé est fourni et est positif, l'utiliser
            if ($prixUnitaire !== null && floatval($prixUnitaire) > 0) {
                $prix = floatval($prixUnitaire);
            } else {
                // Sinon utiliser le prix par défaut de types_besoins
                $prix = isset($type['prix_unitaire']) ? floatval($type['prix_unitaire']) : null;
            }
        }
        $sql = "UPDATE besoins SET quantite_requise = :quantite, description = :description, prix_unitaire = :prix_unitaire WHERE id = :id";
        return $this->db->prepare($sql, [
            'id' => $id,
            'quantite' => $quantite,
            'description' => $description,
            'prix_unitaire' => $prix
        ]);
    }
    
    public function delete($id) {
        $sql = "DELETE FROM besoins WHERE id = :id";
        return $this->db->prepare($sql, ['id' => $id]);
    }
    
    public function getTypes() {
        $sql = "SELECT * FROM types_besoins ORDER BY categorie, nom";
        return $this->db->query($sql);
    }
    
    public function getTypeById($id) {
        $sql = "SELECT * FROM types_besoins WHERE id = :id";
        return $this->db->queryOne($sql, ['id' => $id]);
    }
    
    public function getTypesByCategorie($categorie) {
        $sql = "SELECT * FROM types_besoins WHERE categorie = :categorie ORDER BY nom";
        return $this->db->query($sql, ['categorie' => $categorie]);
    }
    
    public function getResumeByVille() {
        $sql = "SELECT 
                    v.id as ville_id,
                    v.nom as ville_nom,
                    v.region_id as region_id,
                    r.nom as region_nom,
                    COUNT(b.id) as nb_besoins,
                    SUM(b.quantite_requise) as total_requis,
                    SUM(b.quantite_attribuee) as total_attribue,
                    SUM(b.quantite_requise - b.quantite_attribuee) as reste,
                    SUM(b.quantite_requise * COALESCE(b.prix_unitaire, tb.prix_unitaire, 0)) as total_requis_montant,
                    SUM(b.quantite_attribuee * COALESCE(b.prix_unitaire, tb.prix_unitaire, 0)) as total_attribue_montant
                FROM villes v
                LEFT JOIN regions r ON v.region_id = r.id
                LEFT JOIN besoins b ON v.id = b.ville_id
                LEFT JOIN types_besoins tb ON b.type_besoin_id = tb.id
                GROUP BY v.id, v.nom, v.region_id, r.nom
                ORDER BY v.nom";
        return $this->db->query($sql);
    }
    
    public function getPurchasable() {
        $sql = "SELECT b.*, v.nom as ville_nom, tb.nom as type_nom, tb.categorie, tb.unite,
                       v.region_id as region_id, r.nom as region_nom,
                       (b.quantite_requise - b.quantite_attribuee) as reste,
                       ((b.quantite_requise - b.quantite_attribuee) * COALESCE(b.prix_unitaire, tb.prix_unitaire, 0)) as reste_montant
                FROM besoins b
                JOIN villes v ON b.ville_id = v.id
                LEFT JOIN regions r ON v.region_id = r.id
                JOIN types_besoins tb ON b.type_besoin_id = tb.id
                WHERE tb.categorie IN ('nature', 'materiau')
                AND b.prix_unitaire > 0
                AND b.quantite_requise > b.quantite_attribuee
                ORDER BY v.nom, tb.categorie, tb.nom";
        return $this->db->query($sql);
    }
    
    public function getGlobalStats() {
        $sql = "SELECT 
                    SUM(quantite_requise) as total_quantite_requise,
                    SUM(quantite_attribuee) as total_quantite_attribue,
                    SUM(quantite_requise * prix_unitaire) as total_montant_requis,
                    SUM(quantite_attribuee * prix_unitaire) as total_montant_attribue
                FROM besoins";
        return $this->db->queryOne($sql);
    }
}

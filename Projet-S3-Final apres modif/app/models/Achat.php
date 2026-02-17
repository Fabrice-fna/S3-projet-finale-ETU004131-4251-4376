<?php
/**
 * Achat Model
 * BNGRC - Gestion des Dons pour Sinistrés
 * Gère les achats de besoins avec les dons en argent
 */

class Achat {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Obtenir tous les achats
     */
    public function getAll() {
        $sql = "SELECT a.*, 
                       v.nom as ville_nom, 
                       v.region_id as region_id,
                       r.nom as region_nom,
                       tb.nom as type_besoin,
                       tb.categorie,
                       tb.unite,
                       b.quantite_requise,
                       b.quantite_attribuee
                FROM achats a
                JOIN villes v ON a.ville_id = v.id
                LEFT JOIN regions r ON v.region_id = r.id
                JOIN besoins b ON a.besoin_id = b.id
                JOIN types_besoins tb ON b.type_besoin_id = tb.id
                ORDER BY a.date_achat DESC";
        return $this->db->query($sql);
    }
    
    /**
     * Obtenir un achat par ID
     */
    public function getById($id) {
        $sql = "SELECT a.*, 
                       v.nom as ville_nom, 
                       tb.nom as type_besoin,
                       tb.categorie,
                       tb.unite
                FROM achats a
                JOIN villes v ON a.ville_id = v.id
                JOIN besoins b ON a.besoin_id = b.id
                JOIN types_besoins tb ON b.type_besoin_id = tb.id
                WHERE a.id = :id";
        return $this->db->queryOne($sql, ['id' => $id]);
    }
    
    /**
     * Obtenir les achats par ville
     */
    public function getByVille($villeId) {
        $sql = "SELECT a.*, 
                       tb.nom as type_besoin,
                       tb.categorie,
                       tb.unite
                FROM achats a
                JOIN besoins b ON a.besoin_id = b.id
                JOIN types_besoins tb ON b.type_besoin_id = tb.id
                WHERE a.ville_id = :ville_id
                ORDER BY a.date_achat DESC";
        return $this->db->query($sql, ['ville_id' => $villeId]);
    }
    
    /**
     * Créer un achat
     */
    public function create($villeId, $besoinId, $quantite) {
        try {
            $this->db->beginTransaction();
            
            // Obtenir le prix unitaire du besoin
            $sql = "SELECT prix_unitaire, quantite_requise, quantite_attribuee FROM besoins WHERE id = ?";
            $besoin = $this->db->queryOne($sql, [$besoinId]);
            
            if (!$besoin) {
                throw new Exception("Besoin non trouvé");
            }
            
            $prixUnitaire = $besoin['prix_unitaire'];
            
            if ($prixUnitaire <= 0) {
                throw new Exception("Le prix unitaire du besoin n'est pas défini ou est nul");
            }
            
            $montantTotal = $quantite * $prixUnitaire;
            
            // Vérifier le reste du besoin
            $reste = $besoin['quantite_requise'] - $besoin['quantite_attribuee'];
            if ($quantite > $reste) {
                throw new Exception("La quantité demandée (" . $quantite . ") excède le reste du besoin (" . $reste . "). Veuillez saisir une quantité inférieure ou égale au besoin restant.");
            }
            
            // Vérifier les dons en argent disponibles
            $donsArgent = $this->getDonsArgentDisponibles();
            $totalDisponible = 0;
            foreach ($donsArgent as $don) {
                $totalDisponible += $don['disponible'];
            }
            
            if ($montantTotal > $totalDisponible) {
                throw new Exception("Fonds insuffisants. Disponibles: $totalDisponible MGA, Demandés: $montantTotal MGA");
            }
            
            // Insérer l'achat
            $sql = "INSERT INTO achats (ville_id, besoin_id, quantite, prix_unitaire, montant_total) 
                    VALUES (?, ?, ?, ?, ?)";
            $this->db->prepare($sql, [$villeId, $besoinId, $quantite, $prixUnitaire, $montantTotal]);
            $achatId = $this->db->lastInsertId();
            
            // Mettre à jour le besoin (quantité attribuée)
            $sql = "UPDATE besoins SET quantite_attribuee = quantite_attribuee + ? WHERE id = ?";
            $this->db->prepare($sql, [$quantite, $besoinId]);
            
            // Déduire des dons en argent
            $montantRestant = $montantTotal;
            foreach ($donsArgent as $don) {
                if ($montantRestant <= 0) break;
                
                $aDeduir = min($montantRestant, $don['disponible']);
                $sql = "UPDATE dons SET quantite_attribuee = quantite_attribuee + ? WHERE id = ?";
                $this->db->prepare($sql, [$aDeduir, $don['id']]);
                $montantRestant -= $aDeduir;
            }
            
            $this->db->commit();
            
            return [
                'success' => true,
                'id' => $achatId,
                'montant' => $montantTotal,
                'message' => "Achat de $quantite pour $montantTotal MGA enregistré avec succès"
            ];
            
        } catch (Exception $e) {
            $this->db->rollBack();
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }
    
    /**
     * Supprimer un achat
     */
    public function delete($id) {
        try {
            $this->db->beginTransaction();
            
            // Obtenir l'achat
            $achat = $this->getById($id);
            if (!$achat) {
                throw new Exception("Achat non trouvé");
            }
            
            // Récupérer le montant
            $montant = $achat['montant_total'];
            $quantite = $achat['quantite'];
            $besoinId = $achat['besoin_id'];
            
            // Remettre la quantité sur le besoin
            $sql = "UPDATE besoins SET quantite_attribuee = quantite_attribuee - ? WHERE id = ?";
            $this->db->prepare($sql, [$quantite, $besoinId]);
            
            // Récupérer les dons en argent (retirer l'attribution)
            $sql = "UPDATE dons d
                    JOIN types_besoins tb ON d.type_besoin_id = tb.id
                    SET d.quantite_attribuee = GREATEST(0, d.quantite_attribuee - ?)
                    WHERE tb.categorie = 'argent'";
            $this->db->prepare($sql, [$montant]);
            
            // Supprimer l'achat
            $sql = "DELETE FROM achats WHERE id = ?";
            $this->db->prepare($sql, [$id]);
            
            $this->db->commit();
            
            return ['success' => true, 'message' => 'Achat supprimé et fonds récupérés'];
            
        } catch (Exception $e) {
            $this->db->rollBack();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
    
    /**
     * Obtenir les dons en argent disponibles
     */
    public function getDonsArgentDisponibles() {
        $sql = "SELECT d.*, (d.quantite - d.quantite_attribuee) as disponible
                FROM dons d
                JOIN types_besoins tb ON d.type_besoin_id = tb.id
                WHERE tb.categorie = 'argent'
                AND d.quantite > d.quantite_attribuee
                ORDER BY d.date_reception ASC";
        return $this->db->query($sql);
    }
    
    /**
     * Obtenir le total des dons en argent disponibles
     */
    public function getTotalDonsArgentDisponibles() {
        $dons = $this->getDonsArgentDisponibles();
        $total = 0;
        foreach ($dons as $don) {
            $total += $don['disponible'];
        }
        return $total;
    }
    
    /**
     * Obtenir le résumé des achats par ville
     */
    public function getResumeByVille() {
        $sql = "SELECT 
                    v.id as ville_id,
                    v.nom as ville_nom,
                    COUNT(a.id) as nb_achats,
                    SUM(a.montant_total) as total_achats
                FROM villes v
                LEFT JOIN achats a ON v.id = a.ville_id
                GROUP BY v.id, v.nom
                ORDER BY v.nom";
        return $this->db->query($sql);
    }
    
    /**
     * Obtenir les statistiques globales des achats
     */
    public function getGlobalStats() {
        $sql = "SELECT 
                    COUNT(*) as nb_achats,
                    SUM(montant_total) as total_achats,
                    SUM(quantite) as total_quantite
                FROM achats";
        return $this->db->queryOne($sql);
    }
    
    /**
     * Obtenir les achats récents
     */
    public function getRecent($limit = 10) {
        $sql = "SELECT a.*, 
                       v.nom as ville_nom, 
                       tb.nom as type_besoin,
                       tb.unite
                FROM achats a
                JOIN villes v ON a.ville_id = v.id
                JOIN besoins b ON a.besoin_id = b.id
                JOIN types_besoins tb ON b.type_besoin_id = tb.id
                ORDER BY a.date_achat DESC
                LIMIT ?";
        
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param('i', $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        return $rows;
    }
}

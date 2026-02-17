<?php
/**
 * Attribution Model
 * BNGRC - Gestion des Dons pour Sinistrés
 * Gère les attributions de dons aux besoins
 */

class Attribution {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Obtenir toutes les attributions
     */
    public function getAll() {
        $sql = "SELECT a.*, 
                       v.nom as ville_nom, 
                       tb_b.nom as besoin_type,
                       tb_b.unite as unite,
                       tb_d.nom as don_type,
                       d.source_don,
                       d.date_reception
                FROM attributions a
                JOIN besoins b ON a.besoin_id = b.id
                JOIN villes v ON b.ville_id = v.id
                JOIN types_besoins tb_b ON b.type_besoin_id = tb_b.id
                JOIN dons d ON a.don_id = d.id
                JOIN types_besoins tb_d ON d.type_besoin_id = tb_d.id
                ORDER BY a.date_attribution DESC";
        return $this->db->query($sql);
    }
    
    /**
     * Obtenir une attribution par ID
     */
    public function getById($id) {
        $sql = "SELECT a.id, a.besoin_id, a.don_id, a.quantite_attribuee, a.date_attribution,
                       v.nom as ville_nom, 
                       tb_b.nom as besoin_type,
                       tb_b.unite as unite,
                       tb_d.nom as don_type,
                       d.source_don,
                       d.date_reception,
                       b.ville_id
                FROM attributions a
                JOIN besoins b ON a.besoin_id = b.id
                JOIN villes v ON b.ville_id = v.id
                JOIN types_besoins tb_b ON b.type_besoin_id = tb_b.id
                JOIN dons d ON a.don_id = d.id
                JOIN types_besoins tb_d ON d.type_besoin_id = tb_d.id
                WHERE a.id = :id";
        return $this->db->queryOne($sql, ['id' => $id]);
    }
    
    /**
     * Obtenir les attributions par ville
     */
    public function getByVille($villeId) {
        $sql = "SELECT a.*, 
                       tb_b.nom as besoin_type,
                       tb_b.unite as unite,
                       tb_d.nom as don_type,
                       d.source_don
                FROM attributions a
                JOIN besoins b ON a.besoin_id = b.id
                JOIN types_besoins tb_b ON b.type_besoin_id = tb_b.id
                JOIN dons d ON a.don_id = d.id
                JOIN types_besoins tb_d ON d.type_besoin_id = tb_d.id
                WHERE b.ville_id = :ville_id
                ORDER BY a.date_attribution DESC";
        return $this->db->query($sql, ['ville_id' => $villeId]);
    }
    
    /**
     * Obtenir les attributions par besoin
     */
    public function getByBesoin($besoinId) {
        $sql = "SELECT a.*, 
                       tb_d.nom as don_type,
                       d.source_don,
                       d.date_reception
                FROM attributions a
                JOIN dons d ON a.don_id = d.id
                JOIN types_besoins tb_d ON d.type_besoin_id = tb_d.id
                WHERE a.besoin_id = :besoin_id
                ORDER BY a.date_attribution DESC";
        return $this->db->query($sql, ['besoin_id' => $besoinId]);
    }
    
    /**
     * Créer une attribution
     */
    public function create($besoinId, $donId, $quantite) {
        try {
            $this->db->beginTransaction();
            
            // Vérifier la disponibilité du don
            $don = $this->db->queryOne("SELECT * FROM dons WHERE id = ?", [$donId]);
            if (!$don) {
                throw new Exception("Don non trouvé");
            }
            
            $donDisponible = $don['quantite'] - $don['quantite_attribuee'];
            
            // Vérifier le besoin
            $besoin = $this->db->queryOne("SELECT * FROM besoins WHERE id = ?", [$besoinId]);
            if (!$besoin) {
                throw new Exception("Besoin non trouvé");
            }
            
            $besoinReste = $besoin['quantite_requise'] - $besoin['quantite_attribuee'];
            
            // Déterminer la quantité à attribuer (minimum disponible)
            $quantiteAttribuer = min($quantite, $donDisponible, $besoinReste);
            
            // Vérifier si on dépasse le besoin
            if ($quantite > $besoinReste) {
                throw new Exception("La quantité demandée (" . $quantite . ") excède le reste du besoin (" . $besoinReste . "). Veuillez saisir une quantité inférieure ou égale au besoin restant.");
            }
            
            if ($quantiteAttribuer <= 0) {
                throw new Exception("Aucune attribution possible: don ou besoin insuffisant");
            }
            
            // Vérifier si une attribution existe déjà
            $existing = $this->db->queryOne(
                "SELECT * FROM attributions WHERE besoin_id = ? AND don_id = ?",
                [$besoinId, $donId]
            );
            
            if ($existing) {
                // Mettre à jour l'attribution existante
                $this->db->prepare(
                    "UPDATE attributions SET quantite_attribuee = quantite_attribuee + ? WHERE id = ?",
                    [$quantiteAttribuer, $existing['id']]
                );
            } else {
                // Insérer une nouvelle attribution
                $this->db->prepare(
                    "INSERT INTO attributions (besoin_id, don_id, quantite_attribuee) VALUES (?, ?, ?)",
                    [$besoinId, $donId, $quantiteAttribuer]
                );
            }
            
            // Mettre à jour le don
            $this->db->prepare(
                "UPDATE dons SET quantite_attribuee = quantite_attribuee + ? WHERE id = ?",
                [$quantiteAttribuer, $donId]
            );
            
            // Mettre à jour le besoin
            $this->db->prepare(
                "UPDATE besoins SET quantite_attribuee = quantite_attribuee + ? WHERE id = ?",
                [$quantiteAttribuer, $besoinId]
            );
            
            $this->db->commit();
            
            return [
                'success' => true,
                'quantite' => $quantiteAttribuer,
                'message' => "Attribution de $quantiteAttribuer réussie"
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
     * Supprimer une attribution
     */
    public function delete($id) {
        try {
            $this->db->beginTransaction();
            
            // Obtenir l'attribution
            $attribution = $this->getById($id);
            if (!$attribution) {
                throw new Exception("Attribution non trouvée");
            }
            
            // Récupérer la quantité
            $quantite = $attribution['quantite_attribuee'];
            $besoinId = $attribution['besoin_id'];
            $donId = $attribution['don_id'];
            
            // Mettre à jour le don (retirer l'attribution)
            $sql = "UPDATE dons SET quantite_attribuee = quantite_attribuee - :quantite WHERE id = :id";
            $this->db->prepare($sql, ['quantite' => $quantite, 'id' => $donId]);
            
            // Mettre à jour le besoin (retirer l'attribution)
            $sql = "UPDATE besoins SET quantite_attribuee = quantite_attribuee - :quantite WHERE id = :id";
            $this->db->prepare($sql, ['quantite' => $quantite, 'id' => $besoinId]);
            
            // Supprimer l'attribution
            $sql = "DELETE FROM attributions WHERE id = :id";
            $this->db->prepare($sql, ['id' => $id]);
            
            $this->db->commit();
            
            return ['success' => true, 'message' => 'Attribution supprimée'];
            
        } catch (Exception $e) {
            $this->db->rollBack();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
    
    /**
     * Obtenir les statistiques d'attribution
     */
    public function getStats() {
        $sql = "SELECT 
                    SUM(a.quantite_attribuee) as total_attribue,
                    COUNT(DISTINCT a.id) as nb_attributions,
                    COUNT(DISTINCT b.ville_id) as nb_villes_aides
                FROM attributions a
                JOIN besoins b ON a.besoin_id = b.id";
        return $this->db->queryOne($sql);
    }
    
    /**
     * Obtenir les attributions récentes
     */
    public function getRecent($limit = 10) {
        $sql = "SELECT a.*, 
                       v.nom as ville_nom, 
                       tb_b.nom as besoin_type,
                       tb_b.unite as unite,
                       tb_d.nom as don_type
                FROM attributions a
                JOIN besoins b ON a.besoin_id = b.id
                JOIN villes v ON b.ville_id = v.id
                JOIN types_besoins tb_b ON b.type_besoin_id = tb_b.id
                JOIN dons d ON a.don_id = d.id
                JOIN types_besoins tb_d ON d.type_besoin_id = tb_d.id
                ORDER BY a.date_attribution DESC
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

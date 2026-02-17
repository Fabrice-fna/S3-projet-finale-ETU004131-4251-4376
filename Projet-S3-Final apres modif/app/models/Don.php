<?php
class Don {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function getInitiaux() {
        $sql = "SELECT d.*, tb.nom as type_nom, tb.categorie, tb.unite, tb.prix_unitaire
                FROM dons d
                JOIN types_besoins tb ON d.type_besoin_id = tb.id
                WHERE d.is_initial = 1
                ORDER BY tb.nom";
        return $this->db->query($sql);
    }
    
    public function updateQuantiteInitiale($id, $quantite) {
        $sql = "UPDATE dons SET quantite = :quantite WHERE id = :id AND is_initial = 1";
        return $this->db->prepare($sql, ['id' => $id, 'quantite' => $quantite]);
    }
    
    /**
     * Obtenir tous les dons
     */
    public function getAll() {
        $sql = "SELECT d.*, tb.nom as type_nom, tb.categorie, tb.unite, tb.prix_unitaire, tb.prix_unitaire 
                FROM dons d
                JOIN types_besoins tb ON d.type_besoin_id = tb.id
                ORDER BY d.date_reception DESC";
        return $this->db->query($sql);
    }
    
    /**
     * Obtenir un don par ID
     */
    public function getById($id) {
        $sql = "SELECT d.*, tb.nom as type_nom, tb.categorie, tb.unite, tb.prix_unitaire, tb.prix_unitaire 
                FROM dons d
                JOIN types_besoins tb ON d.type_besoin_id = tb.id
                WHERE d.id = :id";
        return $this->db->queryOne($sql, ['id' => $id]);
    }
    
    /**
     * Obtenir les dons disponibles (non entièrement attribués)
     */
    public function getAvailable() {
        $sql = "SELECT d.*, tb.nom as type_nom, tb.categorie, tb.unite, tb.prix_unitaire, tb.prix_unitaire,
                       (d.quantite - d.quantite_attribuee) as disponible
                FROM dons d
                JOIN types_besoins tb ON d.type_besoin_id = tb.id
                WHERE d.quantite > d.quantite_attribuee
                ORDER BY d.date_reception DESC";
        return $this->db->query($sql);
    }
    
    /**
     * Obtenir les dons par type
     */
    public function getByType($typeId) {
        $sql = "SELECT d.*, tb.nom as type_nom, tb.categorie, tb.unite, tb.prix_unitaire, tb.prix_unitaire,
                       (d.quantite - d.quantite_attribuee) as disponible
                FROM dons d
                JOIN types_besoins tb ON d.type_besoin_id = tb.id
                WHERE d.type_besoin_id = :type_id
                ORDER BY d.date_reception DESC";
        return $this->db->query($sql, ['type_id' => $typeId]);
    }
    
    /**
     * Créer un nouveau don
     */
    public function create($typeBenefinId, $quantite, $sourceDon, $description = '', $dateReception = null) {
        $date = $dateReception ?? date('Y-m-d');
        
        $sql = "INSERT INTO dons (type_besoin_id, quantite, source_don, description, date_reception, is_initial) 
                VALUES (:type_id, :quantite, :source, :description, :date_reception, :is_initial)";
        $this->db->prepare($sql, [
            'type_id' => $typeBenefinId,
            'quantite' => $quantite,
            'source' => trim($sourceDon),
            'description' => trim($description),
            'date_reception' => $date,
            'is_initial' => $this->countInitial() < 5 ? 1 : 0
        ]);
        return $this->db->lastInsertId();
    }
    
    /**
     * Mettre à jour un don
     */
    public function update($id, $typeBenefinId, $quantite, $sourceDon, $description = '', $dateReception = null) {
        $date = $dateReception ?? date('Y-m-d');
        
        $sql = "UPDATE dons 
                SET type_besoin_id = :type_id, 
                    quantite = :quantite, 
                    source_don = :source, 
                    description = :description,
                    date_reception = :date_reception 
                WHERE id = :id";
        return $this->db->prepare($sql, [
            'id' => $id,
            'type_id' => $typeBenefinId,
            'quantite' => $quantite,
            'source' => trim($sourceDon),
            'description' => trim($description),
            'date_reception' => $date,
            'is_initial' => $this->countInitial() < 5 ? 1 : 0
        ]);
    }
    
    /**
     * Supprimer un don
     */
    public function delete($id) {
        $sql = "DELETE FROM dons WHERE id = :id";
        return $this->db->prepare($sql, ['id' => $id]);
    }
    
    /**
     * Obtenir le résumé des dons par type
     */
    public function getResumeByType() {
        $sql = "SELECT 
                    tb.id as type_id,
                    tb.nom as type_nom,
                    tb.categorie,
                    tb.unite,
                    SUM(d.quantite) as total_recu,
                    SUM(d.quantite_attribuee) as total_attribue,
                    SUM(d.quantite - d.quantite_attribuee) as disponible
                FROM types_besoins tb
                LEFT JOIN dons d ON tb.id = d.type_besoin_id
                GROUP BY tb.id, tb.nom, tb.categorie, tb.unite
                ORDER BY tb.categorie, tb.nom";
        return $this->db->query($sql);
    }
    
    /**
     * Obtenir les statistiques globales
     */
    public function getGlobalStats() {
        $sql = "SELECT 
                    SUM(quantite) as total_dons,
                    SUM(quantite_attribuee) as total_attribue,
                    COUNT(*) as nb_dons
                FROM dons";
        return $this->db->queryOne($sql);
    }
    
    /**
     * Vérifier si un don peut être attribué
     */
    public function canAllocate($donId, $quantite) {
        $don = $this->getById($donId);
        if (!$don) {
            return ['can' => false, 'message' => 'Don non trouvé'];
        }
        
        $disponible = $don['quantite'] - $don['quantite_attribuee'];
        
        if ($quantite > $disponible) {
            return [
                'can' => false, 
                'message' => "Quantité insuffisante. Disponible: $disponible {$don['unite']}"
            ];
        }
        
        return ['can' => true, 'disponible' => $disponible];
    }
    
    /**
     * Obtenir les dons en argent
     */
    public function getDonsArgent() {
        $sql = "SELECT d.*, tb.nom as type_nom, tb.unite,
                       (d.quantite - d.quantite_attribuee) as disponible
                FROM dons d
                JOIN types_besoins tb ON d.type_besoin_id = tb.id
                WHERE tb.categorie = 'argent'
                ORDER BY d.date_reception DESC";
        return $this->db->query($sql);
    }
    
    /**
     * Obtenir les dons en argent disponibles
     */
    public function getDonsArgentDisponibles() {
        $sql = "SELECT d.*, tb.nom as type_nom, tb.unite,
                       (d.quantite - d.quantite_attribuee) as disponible
                FROM dons d
                JOIN types_besoins tb ON d.type_besoin_id = tb.id
                WHERE tb.categorie = 'argent'
                AND d.quantite > d.quantite_attribuee
                ORDER BY d.date_reception DESC";
        return $this->db->query($sql);
    }
    
    /**
     * Obtenir le total des dons en argent disponibles
     */
    public function getTotalDonsArgentDisponibles() {
        $sql = "SELECT COALESCE(SUM(d.quantite - d.quantite_attribuee), 0) as total
                FROM dons d
                JOIN types_besoins tb ON d.type_besoin_id = tb.id
                WHERE tb.categorie = 'argent'";
        $result = $this->db->queryOne($sql);
        return $result['total'] ?? 0;
    }
    
    /**
     * Obtenir les statistiques des dons en argent
     */
    public function getStatsArgent() {
        $sql = "SELECT 
                    SUM(d.quantite) as total_recu,
                    SUM(d.quantite_attribuee) as total_attribue,
                    SUM(d.quantite - d.quantite_attribuee) as disponible
                FROM dons d
                JOIN types_besoins tb ON d.type_besoin_id = tb.id
                WHERE tb.categorie = 'argent'";
        return $this->db->queryOne($sql);
    }

    
    /**
     * Compter le nombre de dons initiaux (protégés lors du reset)
     */
    private function countInitial() {
        $row = $this->db->queryOne("SELECT COUNT(*) AS nb FROM dons WHERE is_initial = 1");
        return intval($row['nb'] ?? 0);
    }

    /**
     * Liste des pourcentages de vente actifs
     */
    public function getPourcentagesVenteActifs() {
        return $this->db->query("SELECT * FROM pourcentage_ventes WHERE actif = 1 ORDER BY taux ASC");
    }

    public function getPourcentageVenteById($id) {
        return $this->db->queryOne("SELECT * FROM pourcentage_ventes WHERE id = :id", ['id' => $id]);
    }

/**
     * Vendre un don (non-argent) en don d'argent, avec une décote configurable.
     * Règles:
     * - Interdit si le don est déjà lié à une demande (ex: au moins une attribution existante)
     * - Interdit si le don est déjà de catégorie 'argent'
     */

    /**
     * Vendre un don (non-argent) en don d'argent.
     * Règles:
     * - Interdit pour la catégorie 'argent'
     * - Seule la quantité disponible (quantite - quantite_attribuee) peut être vendue
     * - Le prix unitaire vient de types_besoins.prix_unitaire (statique)
     * - La décote vient de pourcentage_ventes (dynamique)
     */
    public function vendreEnArgent($donId, $quantiteVendre, $pourcentage) {
        $don = $this->getById($donId);
        if (!$don) {
            return ['success' => false, 'message' => 'Don non trouvé'];
        }

        if ($don['categorie'] === 'argent') {
            return ['success' => false, 'message' => 'Impossible de vendre un don déjà en argent'];
        }

        $disponible = floatval($don['quantite'] - $don['quantite_attribuee']);
        if ($quantiteVendre <= 0) {
            return ['success' => false, 'message' => 'La quantité à vendre doit être positive'];
        }
        if ($quantiteVendre > $disponible) {
            return ['success' => false, 'message' => "Quantité insuffisante. Disponible: {$disponible} {$don['unite']}" ];
        }

        // Prix unitaire statique (par type)
        $prixUnitaire = isset($don['prix_unitaire']) ? floatval($don['prix_unitaire']) : 0.0;
        if ($prixUnitaire <= 0) {
            return ['success' => false, 'message' => 'Prix unitaire statique introuvable pour ce type de don'];
        }

        // Pourcentage de décote (personnalisable)
        $taux = floatval($pourcentage);
        if ($taux < 0) $taux = 0;
        if ($taux > 100) $taux = 100;

        $montantBrut = round($quantiteVendre * $prixUnitaire, 2);
        $montantNet = round($montantBrut * (1 - ($taux / 100.0)), 2);

        // Type "Argent"
        $typeArgent = $this->db->queryOne("SELECT id FROM types_besoins WHERE categorie = 'argent' ORDER BY id ASC LIMIT 1");
        if (!$typeArgent) {
            return ['success' => false, 'message' => 'Type "Argent" introuvable dans types_besoins'];
        }
        $typeArgentId = intval($typeArgent['id']);

        try {
            $this->db->beginTransaction();

            // Créer le don d'argent résultant (argent reçu)
            $sqlInsertArgent = "INSERT INTO dons (type_besoin_id, quantite, quantite_attribuee, source_don, description, date_reception, is_initial)
                                VALUES (:type_id, :quantite, 0, :source, :description, :date_reception, 0)";
            $this->db->prepare($sqlInsertArgent, [
                'type_id' => $typeArgentId,
                'quantite' => $montantNet,
                'source' => 'Vente de don #' . $donId,
                'description' => "Vente de {$don['type_nom']} | PU: {$prixUnitaire} MGA | Brut: {$montantBrut} MGA | Décote: {$taux}% | Net: {$montantNet} MGA",
                'date_reception' => date('Y-m-d')
            ]);
            $donArgentId = $this->db->lastInsertId();

            // Enregistrer la vente
            $this->db->prepare(
                "INSERT INTO ventes_dons (don_id, pourcentage_id, quantite_vendue, prix_unitaire, montant_brut, taux_decote, montant_net, don_argent_id)
                 VALUES (:don_id, NULL, :qte, :pu, :brut, :taux, :net, :don_argent_id)",
                [
                    'don_id' => $donId,
                    'qte' => $quantiteVendre,
                    'pu' => $prixUnitaire,
                    'brut' => $montantBrut,
                    'taux' => $taux,
                    'net' => $montantNet,
                    'don_argent_id' => $donArgentId
                ]
            );

            // Retirer la quantité vendue du don d'origine
            $this->db->prepare(
                "UPDATE dons SET quantite = quantite - :qte WHERE id = :id",
                ['qte' => $quantiteVendre, 'id' => $donId]
            );

            $this->db->commit();
            return [
                'success' => true,
                'message' => "Vente effectuée: +{$montantNet} MGA (décote {$taux}%)",
                'don_argent_id' => $donArgentId,
                'montant_net' => $montantNet,
                'montant_brut' => $montantBrut,
                'taux' => $taux
            ];
        } catch (Exception $e) {
            $this->db->rollBack();
            return ['success' => false, 'message' => 'Erreur lors de la vente: ' . $e->getMessage()];
        }
    }
}

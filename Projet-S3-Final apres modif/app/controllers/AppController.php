<?php
/**
 * Main Application Controller
 * BNGRC - Gestion des Dons pour Sinistrés
 */

require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/Region.php';
require_once __DIR__ . '/../models/Ville.php';
require_once __DIR__ . '/../models/Besoin.php';
require_once __DIR__ . '/../models/Don.php';
require_once __DIR__ . '/../models/Attribution.php';
require_once __DIR__ . '/../models/Achat.php';

class AppController {
    
    // ============================================
    // VILLES
    // ============================================
    
    /**
     * Liste des villes
     */
    public function villes() {
        $villeModel = new Ville();
        $villes = $villeModel->getAll();
        
        // Obtenir les statistiques pour chaque ville
        foreach ($villes as &$ville) {
            $stats = $villeModel->getStats($ville['id']);
            $ville['nb_besoins'] = $stats['total_besoins'] ?? 0;
            $ville['total_requis'] = $stats['total_requis'] ?? 0;
            $ville['total_attribue'] = $stats['total_attribue'] ?? 0;
        }
        
        Flight::render('villes', ['villes' => $villes]);
    }
    
    /**
     * Créer une ville
     */
    public function createVille() {
        $data = Flight::request()->data;
        
        if (empty($data['nom'])) {
            Flight::json(['success' => false, 'message' => 'Le nom de la ville est requis']);
            return;
        }
        
        $villeModel = new Ville();
        
        if ($villeModel->exists($data['nom'])) {
            Flight::json(['success' => false, 'message' => 'Cette ville existe déjà']);
            return;
        }
        
        try {
            $id = $villeModel->create($data['nom'], $data['description'] ?? '');
            Flight::json(['success' => true, 'message' => 'Ville créée avec succès', 'id' => $id]);
        } catch (Exception $e) {
            Flight::json(['success' => false, 'message' => 'Erreur lors de la création: ' . $e->getMessage()]);
        }
    }
    
    /**
     * Mettre à jour une ville
     */
    public function updateVille($id) {
        $data = Flight::request()->data;
        
        if (empty($data['nom'])) {
            Flight::json(['success' => false, 'message' => 'Le nom de la ville est requis']);
            return;
        }
        
        $villeModel = new Ville();
        
        if ($villeModel->exists($data['nom'], $id)) {
            Flight::json(['success' => false, 'message' => 'Cette ville existe déjà']);
            return;
        }
        
        try {
            $villeModel->update($id, $data['nom'], $data['description'] ?? '');
            Flight::json(['success' => true, 'message' => 'Ville mise à jour avec succès']);
        } catch (Exception $e) {
            Flight::json(['success' => false, 'message' => 'Erreur lors de la mise à jour: ' . $e->getMessage()]);
        }
    }
    
    /**
     * Supprimer une ville
     */
    public function deleteVille($id) {
        try {
            $villeModel = new Ville();
            $villeModel->delete($id);
            Flight::json(['success' => true, 'message' => 'Ville supprimée avec succès']);
        } catch (Exception $e) {
            Flight::json(['success' => false, 'message' => 'Erreur lors de la suppression: ' . $e->getMessage()]);
        }
    }
    
    // ============================================
    // BESOINS
    // ============================================
    
    /**
     * Liste des besoins
     */
    public function besoins() {
        $besoinModel = new Besoin();
        $villeModel = new Ville();
        $regionModel = new Region();
        
        $besoins = $besoinModel->getAll();
        $villes = $villeModel->getAll();
        $regions = $regionModel->getAll();
        $types = $besoinModel->getTypes();
        
        Flight::render('besoins', [
            'besoins' => $besoins,
            'villes' => $villes,
            'regions' => $regions,
            'types' => $types
        ]);
    }
    
    /**
     * Créer ou mettre à jour un besoin
     */
    public function createBesoin() {
        $data = Flight::request()->data;
        
        if (empty($data['ville_id']) || empty($data['type_besoin_id']) || empty($data['quantite'])) {
            Flight::json(['success' => false, 'message' => 'Tous les champs sont requis']);
            return;
        }
        
        if (!is_numeric($data['quantite']) || $data['quantite'] <= 0) {
            Flight::json(['success' => false, 'message' => 'La quantité doit être positive']);
            return;
        }
        
        try {
            $besoinModel = new Besoin();
            $id = $besoinModel->upsert(
                $data['ville_id'],
                $data['type_besoin_id'],
                $data['quantite'],
                $data['description'] ?? ''
            );
            Flight::json(['success' => true, 'message' => 'Besoin enregistré avec succès', 'id' => $id]);
        } catch (Exception $e) {
            Flight::json(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
        }
    }
    
    /**
     * Obtenir les besoins pour une ville (API)
     */
    public function getBesoinsByVille($villeId) {
        $besoinModel = new Besoin();
        $besoins = $besoinModel->getByVille($villeId);
        Flight::json($besoins);
    }
    
    // ============================================
    // DONS
    // ============================================
    
    /**
     * Liste des dons
     */
    public function dons() {
        $donModel = new Don();
        $besoinModel = new Besoin();
        
        $dons = $donModel->getAll();
        $types = $besoinModel->getTypes();
        $donsDisponibles = $donModel->getAvailable();
        $pourcentagesVente = $donModel->getPourcentagesVenteActifs();
        
        // Obtenir les besoins totaux par type pour vérifier s'il y a des besoins non satisfaits
        $besoinsParType = [];
        $db = $besoinModel->getDb();
        foreach ($types as $type) {
            $sql = "SELECT COALESCE(SUM(quantite_requise - quantite_attribuee), 0) as reste 
                    FROM besoins WHERE type_besoin_id = :type_id";
            $result = $db->queryOne($sql, ['type_id' => $type['id']]);
            $besoinsParType[$type['id']] = $result['reste'] ?? 0;
        }
        
        Flight::render('dons', [
            'dons' => $dons,
            'types' => $types,
            'donsDisponibles' => $donsDisponibles,
            'pourcentagesVente' => $pourcentagesVente,
            'besoinsParType' => $besoinsParType
        ]);
    }
    
    /**
     * Créer un don
     */
    public function createDon() {
        $data = Flight::request()->data;
        
        if (empty($data['type_besoin_id']) || empty($data['quantite']) || empty($data['source_don'])) {
            Flight::json(['success' => false, 'message' => 'Tous les champs sont requis']);
            return;
        }
        
        if (!is_numeric($data['quantite']) || $data['quantite'] <= 0) {
            Flight::json(['success' => false, 'message' => 'La quantité doit être positive']);
            return;
        }
        
        try {
            $donModel = new Don();
            $id = $donModel->create(
                $data['type_besoin_id'],
                $data['quantite'],
                $data['source_don'],
                $data['description'] ?? '',
                $data['date_reception'] ?? null
            );
            Flight::json(['success' => true, 'message' => 'Don enregistré avec succès', 'id' => $id]);
        } catch (Exception $e) {
            Flight::json(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
        }
    }
    
    /**
     * Supprimer un don
     */
    public function deleteDon($id) {
        try {
            $donModel = new Don();
            $donModel->delete($id);
            Flight::json(['success' => true, 'message' => 'Don supprimé avec succès']);
        } catch (Exception $e) {
            Flight::json(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
        }
    }

    /**
     * Vendre un don (don -> argent) avec décote.
     * POST /dons/@id/vendre
     * body: quantite, prix_unitaire
     */
    public function vendreDon($id) {
        $data = Flight::request()->data;

        if (empty($data['quantite']) || empty($data['pourcentage'])) {
            Flight::json(['success' => false, 'message' => 'Quantité et pourcentage requis']);
            return;
        }
        if (!is_numeric($data['quantite']) || floatval($data['quantite']) <= 0) {
            Flight::json(['success' => false, 'message' => 'La quantité doit être positive']);
            return;
        }
        if (!is_numeric($data['pourcentage']) || floatval($data['pourcentage']) < 0) {
            Flight::json(['success' => false, 'message' => 'Pourcentage invalide']);
            return;
        }

        $donModel = new Don();
        $result = $donModel->vendreEnArgent(intval($id), floatval($data['quantite']), floatval($data['pourcentage']));
        Flight::json($result);
    }

    /**
     * Réinitialiser les données (dons/besoins) à partir des tables *_standard.
     * Génère des données aléatoires si aucune donnée initiale n'existe.
     * IMPORTANT: ne supprime jamais les données standard.
     */
    public function resetStandard() {
        $db = Database::getInstance();

        try {
            $db->beginTransaction();

            // Supprimer uniquement les données secondaires (is_initial = 0)
            // 1) ventes liées aux dons secondaires (ou aux dons argent générés secondaires)
            $db->prepare("DELETE vd FROM ventes_dons vd
                          JOIN dons d ON vd.don_id = d.id
                          WHERE d.is_initial = 0");

            $db->prepare("DELETE vd FROM ventes_dons vd
                          JOIN dons d ON vd.don_argent_id = d.id
                          WHERE d.is_initial = 0");

            // 2) Les attributions / achats seront supprimés en cascade via FK
            // 3) Supprimer les dons secondaires
            $db->prepare("DELETE FROM dons WHERE is_initial = 0");

            // 4) Supprimer les besoins secondaires
            $db->prepare("DELETE FROM besoins WHERE is_initial = 0");

            // Réinitialiser les valeurs du dashboard aux valeurs initiales enregistrées
            $paramsToReset = [
                'initial_total_besoins' => 0,
                'initial_dons_argent' => 0,
                'initial_achats' => 0,
                'initial_dons_dispatches' => 0
            ];
            
            foreach ($paramsToReset as $key => $defaultVal) {
                $row = $db->queryOne("SELECT valeur FROM parametres WHERE cle = :cle", ['cle' => $key]);
                $val = $row ? floatval($row['valeur']) : $defaultVal;
                $db->prepare(
                    "INSERT INTO parametres (cle, valeur) VALUES (:cle, :valeur) 
                     ON DUPLICATE KEY UPDATE valeur = :valeur2",
                    ['cle' => $key, 'valeur' => $val, 'valeur2' => $val]
                );
            }

            // Vérifier s'il existe des données initiales (is_initial = 1)
            $checkDons = $db->queryOne("SELECT COUNT(*) as nb FROM dons WHERE is_initial = 1");
            $checkBesoins = $db->queryOne("SELECT COUNT(*) as nb FROM besoins WHERE is_initial = 1");

            // Si aucune donnée initiale n'existe, en générer avec des nombres aléatoires
            if (($checkDons['nb'] ?? 0) == 0 || ($checkBesoins['nb'] ?? 0) == 0) {
                // Générer les données initiales avec des valeurs aléatoires
                $this->genererDonneesAleatoires($db);
                $message = 'Données initiales générées avec des valeurs aléatoires.';
            } else {
                $message = 'Données réinitialisées aux valeurs initiales.';
            }

            $db->commit();
            Flight::json(['success' => true, 'message' => $message]);
        } catch (Exception $e) {
            $db->rollBack();
            Flight::json(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
        }
    }
    
    /**
     * Génère des données aléatoires pour les besoins et dons initiaux
     * @param Database $db
     */
    private function genererDonneesAleatoires($db) {
        // Obtenir la ville Ambanja
        $ville = $db->queryOne("SELECT id FROM villes WHERE nom = 'Ambanja'");
        
        // Si la ville n'existe pas, prendre la première
        if (!$ville) {
            $ville = $db->queryOne("SELECT id FROM villes LIMIT 1");
        }
        
        // Obtenir les types de besoins
        $types = $db->query("SELECT id, categorie, prix_unitaire, nom FROM types_besoins");
        
        // Pour les besoins: générer pour Ambanja seulement avec quantité 0
        if ($ville) {
            // Prix unitaire (null pour argent)
            $typeSel = null;
            foreach ($types as $t) {
                if ($t['nom'] === 'Sel') {
                    $typeSel = $t;
                    break;
                }
            }
            
            if ($typeSel) {
                $db->prepare(
                    "INSERT INTO besoins (is_initial, ville_id, type_besoin_id, quantite_requise, quantite_attribuee, prix_unitaire) 
                     VALUES (1, :ville_id, :type_id, 0, 0, :prix_unitaire)",
                    [
                        'ville_id' => $ville['id'],
                        'type_id' => $typeSel['id'],
                        'prix_unitaire' => floatval($typeSel['prix_unitaire'])
                    ]
                );
            }
        }
        
        // Pour les dons: seulement du Sel avec quantité 0
        foreach ($types as $type) {
            if ($type['nom'] === 'Sel') {
                $db->prepare(
                    "INSERT INTO dons (is_initial, type_besoin_id, quantite, quantite_attribuee, source_don, date_reception) 
                     VALUES (1, :type_id, 0, 0, 'Initial', CURDATE())",
                    [
                        'type_id' => $type['id']
                    ]
                );
                break;
            }
        }
    }
    
    // ============================================
    // ATTRIBUTIONS
    // ============================================
    
    /**
     * Liste des attributions
     */
    public function attributions() {
        $attributionModel = new Attribution();
        $besoinModel = new Besoin();
        $donModel = new Don();
        
        $attributions = $attributionModel->getAll();
        $besoins = $besoinModel->getUnsatisfied();
        $dons = $donModel->getAvailable();
        
        Flight::render('attributions', [
            'attributions' => $attributions,
            'besoins' => $besoins,
            'dons' => $dons
        ]);
    }
    
    /**
     * Créer une attribution
     */
    public function createAttribution() {
        $data = Flight::request()->data;
        
        if (empty($data['besoin_id']) || empty($data['don_id']) || empty($data['quantite'])) {
            Flight::json(['success' => false, 'message' => 'Tous les champs sont requis']);
            return;
        }
        
        if (!is_numeric($data['quantite']) || $data['quantite'] <= 0) {
            Flight::json(['success' => false, 'message' => 'La quantité doit être positive']);
            return;
        }
        
        // Vérifier si la quantité est disponible
        $donModel = new Don();
        $verif = $donModel->canAllocate($data['don_id'], $data['quantite']);
        
        if (!$verif['can']) {
            Flight::json(['success' => false, 'message' => $verif['message']]);
            return;
        }
        
        try {
            $attributionModel = new Attribution();
            $result = $attributionModel->create($data['besoin_id'], $data['don_id'], $data['quantite']);
            
            if ($result['success']) {
                Flight::json([
                    'success' => true, 
                    'message' => $result['message'],
                    'quantite' => $result['quantite']
                ]);
            } else {
                Flight::json(['success' => false, 'message' => $result['message']]);
            }
        } catch (Exception $e) {
            Flight::json(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
        }
    }
    
    /**
     * Supprimer une attribution
     */
    public function deleteAttribution($id) {
        try {
            $attributionModel = new Attribution();
            $result = $attributionModel->delete($id);
            Flight::json($result);
        } catch (Exception $e) {
            Flight::json(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
        }
    }
    
    // ============================================
    // TABLEAU DE BORD
    // ============================================
    
    /**
     * Page d'accueil - Tableau de bord
     */
    public function dashboard() {
        $villeModel = new Ville();
        $besoinModel = new Besoin();
        $donModel = new Don();
        $attributionModel = new Attribution();
        $achatModel = new Achat();
        $db = Database::getInstance();
        
        $villes = $villeModel->getAll();
        $resumeBesoins = $besoinModel->getResumeByVille();
        $resumeDons = $donModel->getResumeByType();
        $attributionsRecentes = $attributionModel->getRecent(5);
        $statsDons = $donModel->getGlobalStats();
        $statsAttributions = $attributionModel->getStats();
        $statsAchats = $achatModel->getGlobalStats();
        $statsArgent = $donModel->getStatsArgent();
        $statsBesoins = $besoinModel->getGlobalStats();
        $resumeAchats = $achatModel->getResumeByVille();
        
        // Obtenir les paramètres d'initialisation du dashboard
        $parametres = [];
        $rows = $db->query("SELECT cle, valeur FROM parametres WHERE cle LIKE 'initial_%'");
        foreach ($rows as $row) {
            $parametres[$row['cle']] = $row['valeur'];
        }
        
        Flight::render('dashboard', [
            'villes' => $villes,
            'resumeBesoins' => $resumeBesoins,
            'resumeDons' => $resumeDons,
            'attributionsRecentes' => $attributionsRecentes,
            'statsDons' => $statsDons,
            'statsAttributions' => $statsAttributions,
            'statsAchats' => $statsAchats,
            'statsArgent' => $statsArgent,
            'statsBesoins' => $statsBesoins,
            'resumeAchats' => $resumeAchats,
            'parametres' => $parametres
        ]);
    }
    
    /**
     * API: Statistiques globales
     */
    public function apiStats() {
        $villeModel = new Ville();
        $besoinModel = new Besoin();
        $donModel = new Don();
        $attributionModel = new Attribution();
        $achatModel = new Achat();
        
        $statsBesoins = $besoinModel->getGlobalStats();
        $statsDons = $donModel->getGlobalStats();
        $statsArgent = $donModel->getStatsArgent();
        $statsAttributions = $attributionModel->getStats();
        $statsAchats = $achatModel->getGlobalStats();
        
        $stats = [
            'nb_villes' => count($villeModel->getAll()),
            'nb_besoins' => count($besoinModel->getAll()),
            'nb_dons' => count($donModel->getAll()),
            'nb_achats' => $statsAchats['nb_achats'] ?? 0,
            // Besoins
            'total_besoins_montant' => $statsBesoins['total_montant_requis'] ?? 0,
            'total_besoins_satisfait_montant' => $statsBesoins['total_montant_attribue'] ?? 0,
            // Dons
            'total_dons' => $statsDons['total_dons'] ?? 0,
            'total_dons_attribues' => $statsDons['total_attribue'] ?? 0,
            // Dons argent
            'total_dons_argent' => $statsArgent['total_recu'] ?? 0,
            'total_dons_argent_dispatch' => $statsArgent['total_attribue'] ?? 0,
            'dons_argent_disponible' => $statsArgent['disponible'] ?? 0,
            // Achats
            'total_achats' => $statsAchats['total_achats'] ?? 0,
            // Attributions
            'total_attributions' => $statsAttributions['total_attribue'] ?? 0,
            'nb_attributions' => $statsAttributions['nb_attributions'] ?? 0
        ];
        
        Flight::json($stats);
    }
    
    /**
     * API: Besoins non satisfaits
     */
    public function apiBesoinsNonSatisfaits() {
        $besoinModel = new Besoin();
        $besoins = $besoinModel->getUnsatisfied();
        Flight::json($besoins);
    }
    
    /**
     * API: Dons disponibles
     */
    public function apiDonsDisponibles() {
        $donModel = new Don();
        $dons = $donModel->getAvailable();
        Flight::json($dons);
    }
}

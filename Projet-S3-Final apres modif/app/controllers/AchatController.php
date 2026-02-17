<?php
/**
 * Achat Controller
 * BNGRC - Gestion des Dons pour Sinistrés
 * Gère les achats de besoins avec les dons en argent
 */

require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/Region.php';
require_once __DIR__ . '/../models/Ville.php';
require_once __DIR__ . '/../models/Besoin.php';
require_once __DIR__ . '/../models/Don.php';
require_once __DIR__ . '/../models/Achat.php';

class AchatController {
    
    /**
     * Page liste des achats
     */
    public function index() {
        $achatModel = new Achat();
        $villeModel = new Ville();
        $regionModel = new Region();
        
        // On charge tout et on laisse l'interface filtrer (région/ville) via options statiques
        $villeId = null;
        $achats = $achatModel->getAll();
        
        $villes = $villeModel->getAll();
        $regions = $regionModel->getAll();
        
        Flight::render('achats', [
            'achats' => $achats,
            'villes' => $villes,
            'regions' => $regions,
            'villeId' => $villeId
        ]);
    }
    
    /**
     * Page formulaire d'achat
     */
    public function nouveau() {
        $villeModel = new Ville();
        $regionModel = new Region();
        $besoinModel = new Besoin();
        $achatModel = new Achat();
        $donModel = new Don();
        
        $villes = $villeModel->getAll();
        $regions = $regionModel->getAll();
        $besoins = $besoinModel->getPurchasable();
        $donsArgent = $donModel->getDonsArgentDisponibles();
        $totalDisponible = $donModel->getTotalDonsArgentDisponibles();
        
        Flight::render('achats_form', [
            'villes' => $villes,
            'regions' => $regions,
            'besoins' => $besoins,
            'donsArgent' => $donsArgent,
            'totalDisponible' => $totalDisponible
        ]);
    }
    
    /**
     * API: Obtenir les besoins d'une ville
     */
    public function getBesoinsByVille() {
        $villeId = isset($_GET['ville_id']) ? intval($_GET['ville_id']) : 0;
        
        if ($villeId <= 0) {
            Flight::json(['success' => false, 'message' => 'Ville non spécifiée']);
            return;
        }
        
        $besoinModel = new Besoin();
        $besoins = $besoinModel->getByVille($villeId);
        
        // Filtrer seulement nature et materiau avec prix unitaire
        $filtered = [];
        foreach ($besoins as $b) {
            if (in_array($b['categorie'], ['nature', 'materiau']) 
                && $b['prix_unitaire'] > 0 
                && $b['quantite_requise'] > $b['quantite_attribuee']) {
                $b['reste'] = $b['quantite_requise'] - $b['quantite_attribuee'];
                $b['reste_montant'] = $b['reste'] * $b['prix_unitaire'];
                $filtered[] = $b;
            }
        }
        
        Flight::json($filtered);
    }
    
    /**
     * API: Obtenir le prix unitaire d'un besoin
     */
    public function getPrixUnitaire() {
        $besoinId = isset($_GET['besoin_id']) ? intval($_GET['besoin_id']) : 0;
        
        if ($besoinId <= 0) {
            Flight::json(['success' => false, 'message' => 'Besoin non spécifié']);
            return;
        }
        
        $besoinModel = new Besoin();
        $besoin = $besoinModel->getById($besoinId);
        
        if (!$besoin) {
            Flight::json(['success' => false, 'message' => 'Besoin non trouvé']);
            return;
        }
        
        Flight::json([
            'success' => true,
            'prix_unitaire' => $besoin['prix_unitaire'],
            'quantite_requise' => $besoin['quantite_requise'],
            'quantite_attribuee' => $besoin['quantite_attribuee'],
            'reste' => $besoin['quantite_requise'] - $besoin['quantite_attribuee'],
            'categorie' => $besoin['categorie'],
            'unite' => $besoin['unite']
        ]);
    }
    
    /**
     * API: Vérifier les fonds disponibles
     */
    public function verifierFonds() {
        $donModel = new Don();
        $totalDisponible = $donModel->getTotalDonsArgentDisponibles();
        
        Flight::json([
            'success' => true,
            'disponible' => $totalDisponible
        ]);
    }
    
    /**
     * API: Créer un achat
     */
    public function create() {
        $data = Flight::request()->data;
        
        if (empty($data['ville_id']) || empty($data['besoin_id']) || empty($data['quantite'])) {
            Flight::json(['success' => false, 'message' => 'Tous les champs sont requis']);
            return;
        }
        
        if (!is_numeric($data['quantite']) || $data['quantite'] <= 0) {
            Flight::json(['success' => false, 'message' => 'La quantité doit être positive']);
            return;
        }
        
        $villeId = intval($data['ville_id']);
        $besoinId = intval($data['besoin_id']);
        $quantite = floatval($data['quantite']);
        
        // Vérifier que le besoin est de type nature ou materiau
        $besoinModel = new Besoin();
        $besoin = $besoinModel->getById($besoinId);
        
        if (!$besoin) {
            Flight::json(['success' => false, 'message' => 'Besoin non trouvé']);
            return;
        }
        
        if (!in_array($besoin['categorie'], ['nature', 'materiau'])) {
            Flight::json(['success' => false, 'message' => 'Seuls les besoins en nature ou matériau peuvent être achetés']);
            return;
        }
        
        if ($besoin['prix_unitaire'] <= 0) {
            Flight::json(['success' => false, 'message' => 'Le prix unitaire du besoin n\'est pas défini']);
            return;
        }
        
        $donModel = new Don();
        $totalDisponible = $donModel->getTotalDonsArgentDisponibles();
        $montantTotal = $quantite * $besoin['prix_unitaire'];
        
        if ($montantTotal > $totalDisponible) {
            Flight::json([
                'success' => false, 
                'message' => "Fonds insuffisants. Disponibles: $totalDisponible MGA, Demandés: $montantTotal MGA"
            ]);
            return;
        }
        
        try {
            $achatModel = new Achat();
            $result = $achatModel->create($villeId, $besoinId, $quantite);
            
            Flight::json($result);
        } catch (Exception $e) {
            Flight::json(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
        }
    }
    
    /**
     * API: Supprimer un achat
     */
    public function delete($id) {
        try {
            $achatModel = new Achat();
            $result = $achatModel->delete($id);
            Flight::json($result);
        } catch (Exception $e) {
            Flight::json(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
        }
    }
    
    /**
     * API: Statistiques des achats
     */
    public function stats() {
        $achatModel = new Achat();
        $donModel = new Don();
        
        $statsAchat = $achatModel->getGlobalStats();
        $statsArgent = $donModel->getStatsArgent();
        
        Flight::json([
            'nb_achats' => $statsAchat['nb_achats'] ?? 0,
            'total_achats' => $statsAchat['total_achats'] ?? 0,
            'dons_argent_total' => $statsArgent['total_recu'] ?? 0,
            'dons_argent_dispatch' => $statsArgent['total_attribue'] ?? 0,
            'dons_argent_disponible' => $statsArgent['disponible'] ?? 0
        ]);
    }
}

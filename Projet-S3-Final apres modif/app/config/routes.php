<?php
/**
 * BNGRC - Routes
 * Définition de toutes les routes de l'application
 */

use flight\Engine;

// ============================================
// ROUTES
// ============================================

// Login
Flight::route('GET /login', function() use ($controller) {
    require_once __DIR__ . '/../../app/controllers/LoginController.php';
    $loginController = new LoginController();
    $loginController->index();
});

Flight::route('POST /login', function() use ($controller) {
    require_once __DIR__ . '/../../app/controllers/LoginController.php';
    $loginController = new LoginController();
    $loginController->login();
});

Flight::route('GET /logout', function() use ($controller) {
    require_once __DIR__ . '/../../app/controllers/LoginController.php';
    $loginController = new LoginController();
    $loginController->logout();
});

// Page d'accueil - Tableau de bord (protégé)
Flight::route('GET /', function() use ($controller) {
    // Vérifier si l'utilisateur est connecté
    if (!isset($_SESSION['utilisateur_id'])) {
        Flight::redirect('/login');
        return;
    }
    $controller->dashboard();
});

// Page récapitulation (protégé)
Flight::route('GET /recapitulation', function() use ($controller) {
    // Vérifier si l'utilisateur est connecté
    if (!isset($_SESSION['utilisateur_id'])) {
        Flight::redirect('/login');
        return;
    }
    Flight::render('recapitulation', []);
});

// ============================================
// VILLES
// ============================================

// Liste des villes
Flight::route('GET /villes', function() use ($controller) {
    // Vérifier si l'utilisateur est connecté
    if (!isset($_SESSION['utilisateur_id'])) {
        Flight::redirect('/login');
        return;
    }
    $controller->villes();
});

// Créer une ville (API)
Flight::route('POST /villes', function() use ($controller) {
    // Vérifier si l'utilisateur est connecté
    if (!isset($_SESSION['utilisateur_id'])) {
        Flight::json(['success' => false, 'message' => 'Non autorisé']);
        return;
    }
    $controller->createVille();
});

// Mettre à jour une ville (API)
Flight::route('POST /villes/@id', function($id) use ($controller) {
    // Vérifier si l'utilisateur est connecté
    if (!isset($_SESSION['utilisateur_id'])) {
        Flight::json(['success' => false, 'message' => 'Non autorisé']);
        return;
    }
    $controller->updateVille($id);
});

// Supprimer une ville (API)
Flight::route('DELETE /villes/@id', function($id) use ($controller) {
    // Vérifier si l'utilisateur est connecté
    if (!isset($_SESSION['utilisateur_id'])) {
        Flight::json(['success' => false, 'message' => 'Non autorisé']);
        return;
    }
    $controller->deleteVille($id);
});

// ============================================
// BESOINS
// ============================================

// Liste des besoins
Flight::route('GET /besoins', function() use ($controller) {
    // Vérifier si l'utilisateur est connecté
    if (!isset($_SESSION['utilisateur_id'])) {
        Flight::redirect('/login');
        return;
    }
    $controller->besoins();
});

// Créer un besoin (API)
Flight::route('POST /besoins', function() use ($controller) {
    // Vérifier si l'utilisateur est connecté
    if (!isset($_SESSION['utilisateur_id'])) {
        Flight::json(['success' => false, 'message' => 'Non autorisé']);
        return;
    }
    $controller->createBesoin();
});

// Obtenir les besoins par ville (API)
Flight::route('GET /besoins/ville/@villeId', function($villeId) use ($controller) {
    // Vérifier si l'utilisateur est connecté
    if (!isset($_SESSION['utilisateur_id'])) {
        Flight::json(['success' => false, 'message' => 'Non autorisé']);
        return;
    }
    $controller->getBesoinsByVille($villeId);
});

// ============================================
// DONS
// ============================================

// Liste des dons
Flight::route('GET /dons', function() use ($controller) {
    // Vérifier si l'utilisateur est connecté
    if (!isset($_SESSION['utilisateur_id'])) {
        Flight::redirect('/login');
        return;
    }
    $controller->dons();
});

// Créer un don (API)
Flight::route('POST /dons', function() use ($controller) {
    // Vérifier si l'utilisateur est connecté
    if (!isset($_SESSION['utilisateur_id'])) {
        Flight::json(['success' => false, 'message' => 'Non autorisé']);
        return;
    }
    $controller->createDon();
});

// Supprimer un don (API)
Flight::route('DELETE /dons/@id', function($id) use ($controller) {
    // Vérifier si l'utilisateur est connecté
    if (!isset($_SESSION['utilisateur_id'])) {
        Flight::json(['success' => false, 'message' => 'Non autorisé']);
        return;
    }
    $controller->deleteDon($id);
});

// Vendre un don (API)
Flight::route('POST /dons/@id/vendre', function($id) use ($controller) {
    if (!isset($_SESSION['utilisateur_id'])) {
        Flight::json(['success' => false, 'message' => 'Non autorisé']);
        return;
    }
    $controller->vendreDon($id);
});

// ============================================
// ADMIN - RESET STANDARD (API)
// ============================================

Flight::route('POST /admin/reset-standard', function() use ($controller) {
    if (!isset($_SESSION['utilisateur_id'])) {
        Flight::json(['success' => false, 'message' => 'Non autorisé']);
        return;
    }
    $controller->resetStandard();
});

// ============================================
// ATTRIBUTIONS
// ============================================

// Liste des attributions
Flight::route('GET /attributions', function() use ($controller) {
    // Vérifier si l'utilisateur est connecté
    if (!isset($_SESSION['utilisateur_id'])) {
        Flight::redirect('/login');
        return;
    }
    $controller->attributions();
});

// Créer une attribution (API)
Flight::route('POST /attributions', function() use ($controller) {
    // Vérifier si l'utilisateur est connecté
    if (!isset($_SESSION['utilisateur_id'])) {
        Flight::json(['success' => false, 'message' => 'Non autorisé']);
        return;
    }
    $controller->createAttribution();
});

// Supprimer une attribution (API)
Flight::route('DELETE /attributions/@id', function($id) use ($controller) {
    // Vérifier si l'utilisateur est connecté
    if (!isset($_SESSION['utilisateur_id'])) {
        Flight::json(['success' => false, 'message' => 'Non autorisé']);
        return;
    }
    $controller->deleteAttribution($id);
});

// ============================================
// ACHATS (V2)
// ============================================

// Liste des achats
Flight::route('GET /achats', function() use ($controller) {
    // Vérifier si l'utilisateur est connecté
    if (!isset($_SESSION['utilisateur_id'])) {
        Flight::redirect('/login');
        return;
    }
    require_once __DIR__ . '/../../app/controllers/AchatController.php';
    $achatController = new AchatController();
    $achatController->index();
});

// Nouveau achat
Flight::route('GET /achats/nouveau', function() use ($controller) {
    // Vérifier si l'utilisateur est connecté
    if (!isset($_SESSION['utilisateur_id'])) {
        Flight::redirect('/login');
        return;
    }
    require_once __DIR__ . '/../../app/controllers/AchatController.php';
    $achatController = new AchatController();
    $achatController->nouveau();
});

// API: Obtenir les besoins d'une ville pour achat
Flight::route('GET /api/achats/besoins', function() use ($controller) {
    // Vérifier si l'utilisateur est connecté
    if (!isset($_SESSION['utilisateur_id'])) {
        Flight::json(['success' => false, 'message' => 'Non autorisé']);
        return;
    }
    require_once __DIR__ . '/../../app/controllers/AchatController.php';
    $achatController = new AchatController();
    $achatController->getBesoinsByVille();
});

// API: Vérifier les fonds disponibles
Flight::route('GET /api/achats/verifier-fonds', function() use ($controller) {
    // Vérifier si l'utilisateur est connecté
    if (!isset($_SESSION['utilisateur_id'])) {
        Flight::json(['success' => false, 'message' => 'Non autorisé']);
        return;
    }
    require_once __DIR__ . '/../../app/controllers/AchatController.php';
    $achatController = new AchatController();
    $achatController->verifierFonds();
});

// API: Créer un achat
Flight::route('POST /api/achats', function() use ($controller) {
    // Vérifier si l'utilisateur est connecté
    if (!isset($_SESSION['utilisateur_id'])) {
        Flight::json(['success' => false, 'message' => 'Non autorisé']);
        return;
    }
    require_once __DIR__ . '/../../app/controllers/AchatController.php';
    $achatController = new AchatController();
    $achatController->create();
});

// API: Supprimer un achat
Flight::route('DELETE /api/achats/@id', function($id) use ($controller) {
    // Vérifier si l'utilisateur est connecté
    if (!isset($_SESSION['utilisateur_id'])) {
        Flight::json(['success' => false, 'message' => 'Non autorisé']);
        return;
    }
    require_once __DIR__ . '/../../app/controllers/AchatController.php';
    $achatController = new AchatController();
    $achatController->delete($id);
});

// API: Statistiques des achats
Flight::route('GET /api/achats/stats', function() use ($controller) {
    // Vérifier si l'utilisateur est connecté
    if (!isset($_SESSION['utilisateur_id'])) {
        Flight::json(['success' => false, 'message' => 'Non autorisé']);
        return;
    }
    require_once __DIR__ . '/../../app/controllers/AchatController.php';
    $achatController = new AchatController();
    $achatController->stats();
});

// ============================================
// API STATS GLOBALES (AJAX)
// ============================================

// Statistiques globales (API)
Flight::route('GET /api/stats', function() use ($controller) {
    // Vérifier si l'utilisateur est connecté
    if (!isset($_SESSION['utilisateur_id'])) {
        Flight::json(['success' => false, 'message' => 'Non autorisé']);
        return;
    }
    $controller->apiStats();
});

// Besoins non satisfaits (API)
Flight::route('GET /api/besoins/non-satisfaits', function() use ($controller) {
    // Vérifier si l'utilisateur est connecté
    if (!isset($_SESSION['utilisateur_id'])) {
        Flight::json(['success' => false, 'message' => 'Non autorisé']);
        return;
    }
    $controller->apiBesoinsNonSatisfaits();
});

// Dons disponibles (API)
Flight::route('GET /api/dons/disponibles', function() use ($controller) {
    // Vérifier si l'utilisateur est connecté
    if (!isset($_SESSION['utilisateur_id'])) {
        Flight::json(['success' => false, 'message' => 'Non autorisé']);
        return;
    }
    $controller->apiDonsDisponibles();
});


// ============================================
// ERREUR 404
// ============================================

Flight::map('notFound', function() {
    Flight::render('404', [], '404');
});

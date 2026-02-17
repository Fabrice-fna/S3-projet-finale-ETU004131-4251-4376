<?php
/**
 * BNGRC - Configuration Bootstrap
 * Point d'entrée pour la configuration de l'application
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Démarrer la session
session_start();

// Autoloader for Flight PHP
require_once __DIR__ . '/../../vendor/autoload.php';

// Import classes
use flight\Engine;
use flight\core\Dispatcher;

// Configuration de Flight
Flight::set('flight.base_url', '');
Flight::set('flight.views.path', __DIR__ . '/../../app/views');

// Configuration de la base de données
Flight::register('db', 'Database');

// Charger le contrôleur
require_once __DIR__ . '/../../app/controllers/AppController.php';
$controller = new AppController();

// Retourner le contrôleur pour utilisation dans les routes
return $controller;

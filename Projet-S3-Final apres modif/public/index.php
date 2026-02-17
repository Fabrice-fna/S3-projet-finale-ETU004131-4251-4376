<?php
/**
 * BNGRC - Gestion des Dons pour Sinistrés
 * Entry Point
 */

// Charger la configuration
require_once __DIR__ . '/../app/config/bootstrap.php';
require_once __DIR__ . '/../app/config/services.php';
require_once __DIR__ . '/../app/config/routes.php';

// Démarrer l'application
Flight::start();

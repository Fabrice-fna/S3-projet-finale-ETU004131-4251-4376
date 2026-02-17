<?php
require_once __DIR__ . '/../models/Utilisateur.php';

class LoginController {
    
    public function index() {
        // Vérifier si un utilisateur est déjà connecté via session
        if (isset($_SESSION['utilisateur_id'])) {
            // Rediriger vers le dashboard
            Flight::redirect('/');
            return;
        }
        
        // Vérifier si on peut faire un auto-login (cookie)
        if (isset($_COOKIE['bngrc_user_id'])) {
            $utilisateurModel = new Utilisateur();
            $utilisateur = $utilisateurModel->getById($_COOKIE['bngrc_user_id']);
            
            if ($utilisateur) {
                $_SESSION['utilisateur_id'] = $utilisateur['id'];
                $_SESSION['utilisateur_nom'] = $utilisateur['nom'];
                
                Flight::redirect('/');
                return;
            }
        }
        
        Flight::render('login', ['error' => '']);
    }
    
    public function login() {
        $data = Flight::request()->data;
        $nom = isset($data['nom']) ? trim($data['nom']) : '';
        $existingUser = isset($data['existing_user']) ? true : false;
        
        if (empty($nom)) {
            Flight::render('login', ['error' => 'Veuillez entrer votre nom']);
            return;
        }
        
        $utilisateurModel = new Utilisateur();
        
        if ($existingUser) {
            $utilisateur = $utilisateurModel->getByNom($nom);
            
            if (!$utilisateur) {
                Flight::render('login', ['error' => 'Ce compte n\'existe pas. Créez un nouveau compte.']);
                return;
            }
            
            $_SESSION['utilisateur_id'] = $utilisateur['id'];
            $_SESSION['utilisateur_nom'] = $utilisateur['nom'];
            
            setcookie('bngrc_user_id', $utilisateur['id'], time() + (30 * 24 * 60 * 60), '/');
            
            Flight::redirect('/');
        } else {
            if ($utilisateurModel->exists($nom)) {
                Flight::render('login', ['error' => 'Ce nom existe déjà. Cliquez sur "J\'ai déjà un compte" pour vous connecter.']);
                return;
            }
            
            $id = $utilisateurModel->create($nom);
            
            if ($id) {
                $_SESSION['utilisateur_id'] = $id;
                $_SESSION['utilisateur_nom'] = $nom;
                
                setcookie('bngrc_user_id', $id, time() + (30 * 24 * 60 * 60), '/');
                
                Flight::redirect('/');
            } else {
                Flight::render('login', ['error' => 'Erreur lors de la création du compte']);
            }
        }
    }
    
    public function logout() {
        session_destroy();
        
        setcookie('bngrc_user_id', '', time() - 3600, '/');
        
        Flight::redirect('/login');
    }
}

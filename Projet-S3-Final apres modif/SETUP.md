# BNGRC - Gestion des Dons pour Sinistrés

## Installation sur Ubuntu 24 avec XAMPP

### Prérequis

- Ubuntu 24.04 LTS
- XAMPP pour Linux (Apache, MySQL, PHP)

### Étape 1: Installation de XAMPP

```bash
# Télécharger XAMPP
wget https://downloads.apachefriends.org/xampp_files/8.2.12/xampp-linux-x64-8.2.12-0-installer.run

# Rendre le fichier exécutable
chmod +x xampp-linux-x64-8.2.12-0-installer.run

# Exécuter l'installateur
sudo ./xampp-linux-x64-8.2.12-0-installer.run
```

Suivez les instructions à l'écran. Par défaut, XAMPP s'installe dans `/opt/lampp`.

### Étape 2: Configuration de MySQL

```bash
# Démarrer XAMPP
sudo /opt/lampp/lampp start

# Ou démarrer uniquement MySQL
sudo /opt/lampp/lampp startmysql
```

### Étape 3: Création de la base de données

```bash
# Se connecter à MySQL
sudo /opt/lampp/lampp security
# Ou directement
mysql -u root -p
```

Créer la base de données avec phpMyAdmin (accessible à http://localhost/phpmyadmin):

1. Ouvrez phpMyAdmin (http://localhost/phpmyadmin)
2. Cliquez sur "Nouvelle base de données"
3. Nom: `bngrc_dons`
4. Sélectionnez "utf8mb4_unicode_ci" comme interclassement
5. Cliquez sur "Créer"

Puis importez le fichier `config/database.sql`:
- Cliquez sur l'onglet "Importer"
- Sélectionnez le fichier `config/database.sql`
- Cliquez sur "Exécuter"

### Étape 4: Configuration du projet

```bash
# Naviguer vers le dossier htdocs
cd /opt/lampp/htdocs

# Créer le projet (ou copier les fichiers)
# Supposons que votre projet est dans: /home/toky/S3/Web/Exam\ final/Projet-S3-Final

# Créer un lien symbolique
sudo ln -s /home/toky/S3/Web/Exam\ final/Projet-S3-Final /opt/lampp/htdocs/bngrc

# OU copier les fichiers
sudo cp -r /home/toky/S3/Web/Exam\ final/Projet-S3-Final /opt/lampp/htdocs/bngrc
```

### Étape 5: Installation des dépendances PHP

```bash
# Naviguer vers le projet
cd /opt/lampp/htdocs/bngrc

# Installer Composer (si pas installé)
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Installer les dépendances
composer install
```

### Étape 6: Lancement de l'application

```bash
# Méthode 1: Avec PHP built-in server (recommandé pour le développement)
cd /opt/lampp/htdocs/bngrc
php -S localhost:8000 -t public

# L'application sera accessible à http://localhost:8000
```

### Structure du projet

```
bngrc/
├── app/
│   ├── controllers/
│   │   └── AppController.php
│   ├── models/
│   │   ├── Database.php
│   │   ├── Ville.php
│   │   ├── Besoin.php
│   │   ├── Don.php
│   │   └── Attribution.php
│   └── views/
│       ├── layout.php
│       ├── dashboard.php
│       ├── villes.php
│       ├── besoins.php
│       ├── dons.php
│       ├── attributions.php
│       └── 404.php
├── config/
│   └── database.sql
├── public/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── app.js
│   ├── index.php
│   └── .htaccess
├── composer.json
└── SETUP.md
```

### Configuration de la base de données

Si vous utilisez des identifiants différents, modifiez le fichier `app/models/Database.php`:

```php
private $host = 'localhost';
private $dbname = 'bngrc_dons';
private $username = 'root';      // Votre nom d'utilisateur
private $password = '';          // Votre mot de passe
```

### Fonctionnalités

1. **Gestion des villes**: Ajouter, modifier, supprimer des villes sinistrées
2. **Gestion des besoins**: Saisie des besoins par ville (riz, huile, tôles, clous, argent...)
3. **Gestion des dons**: Enregistrement des dons collectés par type
4. **Attributions**: Attribution partielle ou totale de dons aux besoins
5. **Tableau de bord**: Vue d'ensemble avec statistiques et progression

### Types de besoins disponibles

- **Nature**: Riz, Huiles, Sucre, Sel, Farine
- **Matériau**: Tôle, Bois, Clou, Ciment, Sable
- **Argent**: Aide financière en Ariary (MGA)

### Dépannage

**Erreur de connexion à la base de données:**
- Vérifiez que MySQL est démarré: `sudo /opt/lampp/lampp status`
- Vérifiez les identifiants dans `app/models/Database.php`
- Vérifiez que la base de données existe

**Erreur 404:**
- Assurez-vous que le fichier `.htaccess` est dans le dossier `public`
- Vérifiez que mod_rewrite est activé dans Apache

**Erreur de permissions:**
```bash
sudo chmod -R 755 /opt/lampp/htdocs/bngrc
sudo chmod -R 777 /opt/lampp/htdocs/bngrc/storage
```

### Commandes utiles

```bash
# Démarrer XAMPP
sudo /opt/lampp/lampp start

# Arrêter XAMPP
sudo /opt/lampp/lampp stop

# Redémarrer Apache
sudo /opt/lampp/lampp restart

# Voir les logs Apache
tail -f /opt/lampp/logs/error_log
```

### Contributeurs

- Développement: Application Web BNGRC
- Cadre: Projet S3 - Exam Final

### Licence

Usage interne - BNGRC Madagascar

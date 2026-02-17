<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="BNGRC - Gestion des Dons pour Sinistrés">
    <title><?php echo isset($title) ? $title . ' - ' : ''; ?>BNGRC - Gestion des Dons</title>
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="navbar-brand">
                <i class="fas fa-hands-helping"></i>
                <span>BNGRC</span>
            </div>
            <button class="navbar-toggle" onclick="toggleNavbar()">
                <i class="fas fa-bars"></i>
            </button>
            <ul class="navbar-menu" id="navbarMenu">
                <li><a href="/" class="<?php echo $page === 'dashboard' ? 'active' : ''; ?>">
                    <i class="fas fa-chart-line"></i> Tableau de bord
                </a></li>
                <li><a href="/villes" class="<?php echo $page === 'villes' ? 'active' : ''; ?>">
                    <i class="fas fa-city"></i> Villes
                </a></li>
                <li><a href="/besoins" class="<?php echo $page === 'besoins' ? 'active' : ''; ?>">
                    <i class="fas fa-clipboard-list"></i> Besoins
                </a></li>
                <li><a href="/dons" class="<?php echo $page === 'dons' ? 'active' : ''; ?>">
                    <i class="fas fa-gift"></i> Dons
                </a></li>
                <li><a href="/attributions" class="<?php echo $page === 'attributions' ? 'active' : ''; ?>">
                    <i class="fas fa-handshake"></i> Attributions
                </a></li>
                <li><a href="/achats" class="<?php echo $page === 'achats' ? 'active' : ''; ?>">
                    <i class="fas fa-shopping-cart"></i> Achats
                </a></li>
                <li><a href="/recapitulation" class="<?php echo $page === 'recapitulation' ? 'active' : ''; ?>">
                    <i class="fas fa-chart-pie"></i> Récapitulation
                </a></li>
                <?php if (isset($_SESSION['utilisateur_nom'])): ?>
                <li class="navbar-user">
                    <span class="user-name"><i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['utilisateur_nom']); ?></span>
                    <a href="/logout" class="btn-logout" title="Déconnexion">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <?php echo $content; ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> BNGRC - Bureau National de Gestion des Risques et Catastrophes</p>
            <p>ETU004131-4251-4376</p>
        </div>
    </footer>

    <!-- Modals Container -->
    <div id="modalContainer"></div>

    <!-- Toast Notifications -->
    <div id="toastContainer" class="toast-container"></div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="/js/app.js"></script>
</body>
</html>

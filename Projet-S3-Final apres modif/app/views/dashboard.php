<?php
// Page title
$page = 'dashboard';
$title = 'Tableau de bord';

// Stats cards
$nbVilles = count($villes);
$nbBesoins = 0;
$totalBesoinsMontant = 0;
$totalAttribueMontant = 0;
$totalDons = 0;
$totalDonsAttribues = 0;
$totalDonsArgent = 0;
$totalAchats = 0;

foreach ($resumeBesoins as $rb) {
    $nbBesoins += $rb['nb_besoins'];
    $totalBesoinsMontant += $rb['total_requis_montant'] ?? 0;
    $totalAttribueMontant += $rb['total_attribue_montant'] ?? 0;
}

foreach ($resumeDons as $rd) {
    $totalDons += $rd['total_recu'] ?? 0;
    $totalDonsAttribues += $rd['total_attribue'] ?? 0;
    if ($rd['categorie'] === 'argent') {
        $totalDonsArgent = $rd['total_recu'] ?? 0;
    }
}

$totalAchats = $statsAchats['total_achats'] ?? 0;

// Vérifier si on doit utiliser les valeurs initiales
$useInitialValues = false;
if (isset($parametres) && is_array($parametres)) {
    // Si les paramètres initiaux sont définis dans la base de données, les utiliser
    // On vérifie si AU MOINS un paramètre initial est défini
    if (isset($parametres['initial_total_besoins']) || isset($parametres['initial_dons_argent']) || 
        isset($parametres['initial_achats']) || isset($parametres['initial_dons_dispatches'])) {
        $useInitialValues = true;
    }
}

if ($useInitialValues) {
    $totalBesoinsMontant = isset($parametres['initial_total_besoins']) ? floatval($parametres['initial_total_besoins']) : 0;
    $totalDonsArgent = isset($parametres['initial_dons_argent']) ? floatval($parametres['initial_dons_argent']) : 0;
    $totalAchats = isset($parametres['initial_achats']) ? floatval($parametres['initial_achats']) : 0;
    $totalDonsDispatch = isset($parametres['initial_dons_dispatches']) ? floatval($parametres['initial_dons_dispatches']) : 0;
}



// Argent disponible (dons argent - achats)
$argentDisponible = $totalDonsArgent - $totalAchats;
ob_start();
?>

<!-- Page Header -->
<div class="page-header">
    <div class="header-content">
        <h1><i class="fas fa-chart-line"></i> Tableau de bord</h1>
        <p>Vue d'ensemble de la gestion des dons pour les sinistrés</p>
    </div>
    <div class="header-actions">
        <button class="btn btn-secondary" onclick="resetStandardData()" title="Réinitialiser les données (dons & besoins) au standard">
            <i class="fas fa-rotate-left"></i> Réinitialiser (standard)
        </button>
    </div>
</div>

<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-card stat-primary">
        <div class="stat-icon">
            <i class="fas fa-city"></i>
        </div>
        <div class="stat-content">
            <h3><?php echo $nbVilles; ?></h3>
            <p>Villes sinistrées</p>
        </div>
    </div>
    
    <div class="stat-card stat-warning">
        <div class="stat-icon">
            <i class="fas fa-clipboard-list"></i>
        </div>
        <div class="stat-content">
            <h3><?php echo number_format($totalBesoinsMontant, 0, ',', ' '); ?></h3>
            <p>Total besoins (MGA)</p>
        </div>
    </div>
    
    <div class="stat-card stat-success">
        <div class="stat-icon">
            <i class="fas fa-gift"></i>
        </div>
        <div class="stat-content">
            <h3><?php echo number_format($totalDonsArgent, 0, ',', ' '); ?></h3>
            <p>Dons argent reçus</p>
        </div>
    </div>
    
    <div class="stat-card stat-info">
        <div class="stat-icon">
            <i class="fas fa-handshake"></i>
        </div>
        <div class="stat-content">
            <h3><?php echo number_format($totalAttribueMontant, 0, ',', ' '); ?></h3>
            <p>Besoins satisfaits</p>
        </div>
    </div>
    
    <div class="stat-card stat-danger">
        <div class="stat-icon">
            <i class="fas fa-shopping-cart"></i>
        </div>
        <div class="stat-content">
            <h3><?php echo number_format($totalAchats, 0, ',', ' '); ?></h3>
            <p>Achats réalisés</p>
        </div>
    </div>
    
    <div class="stat-card stat-secondary">
        <div class="stat-icon">
            <i class="fas fa-coins"></i>
        </div>
        <div class="stat-content">
            <h3><?php echo number_format($useInitialValues ? $totalDonsDispatch : ($totalDonsAttribues + $totalAchats), 0, ',', ' '); ?></h3>
            <p>Dons dispatchés</p>
        </div>
    </div>
</div>

<!-- Progress Overview -->
<div class="dashboard-grid">
    <!-- Besoins par Ville -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-city"></i> Besoins par ville</h2>
        </div>
        <div class="card-body">
            <?php if (empty($resumeBesoins)): ?>
                <p class="empty-message">Aucune ville enregistrée</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Ville</th>
                                <th>Besoins</th>
                                <th>Montant requis</th>
                                <th>Montant attribué</th>
                                <th>Achats</th>
                                <th>Progression</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($resumeBesoins as $rb): ?>
                                <?php 
                                    $pourcentage = $rb['total_requis_montant'] > 0 
                                        ? round(($rb['total_attribue_montant'] / $rb['total_requis_montant']) * 100, 1) 
                                        : 0;
                                    
                                    // Get purchases for this ville
                                    $achatsVille = 0;
                                    foreach ($resumeAchats as $ra) {
                                        if ($ra['ville_id'] == $rb['ville_id']) {
                                            $achatsVille = $ra['total_achats'] ?? 0;
                                            break;
                                        }
                                    }
                                ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($rb['ville_nom']); ?></strong></td>
                                    <td><?php echo $rb['nb_besoins']; ?></td>
                                    <td><?php echo number_format($rb['total_requis_montant'] ?? 0, 0, ',', ' '); ?> MGA</td>
                                    <td><?php echo number_format($rb['total_attribue_montant'] ?? 0, 0, ',', ' '); ?> MGA</td>
                                    <td class="text-danger"><?php echo number_format($achatsVille, 0, ',', ' '); ?> MGA</td>
                                    <td>
                                        <div class="progress-bar">
                                            <div class="progress-fill" style="width: <?php echo $pourcentage; ?>%"></div>
                                            <span class="progress-text"><?php echo $pourcentage; ?>%</span>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Dons par Type -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-gift"></i> Dons par type</h2>
        </div>
        <div class="card-body">
            <?php if (empty($resumeDons)): ?>
                <p class="empty-message">Aucun don enregistré</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Catégorie</th>
                                <th>Reçu</th>
                                <th>Attribué</th>
                                <th>Disponible</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($resumeDons as $rd): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($rd['type_nom']); ?></strong></td>
                                    <td>
                                        <span class="badge badge-<?php 
                                            echo $rd['categorie'] === 'nature' ? 'success' : 
                                                ($rd['categorie'] === 'materiau' ? 'warning' : 'info'); 
                                        ?>">
                                            <?php echo ucfirst($rd['categorie']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo number_format($rd['total_recu'] ?? 0, 0, ',', ' ') . ' ' . $rd['unite']; ?></td>
                                    <td><?php echo number_format($rd['total_attribue'] ?? 0, 0, ',', ' '); ?></td>
                                    <td>
                                        <?php $disponible = $rd['total_recu'] - $rd['total_attribue']; ?>
                                        <span class="<?php echo $disponible > 0 ? 'text-success' : 'text-muted'; ?>">
                                            <?php echo number_format($disponible, 0, ',', ' '); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Attributions et Achats Récents -->
<div class="dashboard-grid">
    <!-- Attributions Récentes -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-clock"></i> Attributions récentes</h2>
        </div>
        <div class="card-body">
            <?php if (empty($attributionsRecentes)): ?>
                <p class="empty-message">Aucune attribution récente</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Ville</th>
                                <th>Type de besoin</th>
                                <th>Source du don</th>
                                <th>Quantité</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($attributionsRecentes as $attr): ?>
                                <tr>
                                    <td><?php echo date('d/m/Y H:i', strtotime($attr['date_attribution'])); ?></td>
                                    <td><strong><?php echo htmlspecialchars($attr['ville_nom']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($attr['besoin_type']); ?></td>
                                    <td><?php echo htmlspecialchars($attr['don_type']); ?></td>
                                    <td><?php echo number_format($attr['quantite_attribuee'], 0, ',', ' ') . ' ' . $attr['unite']; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Achats Récents -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-shopping-cart"></i> Achats récents</h2>
        </div>
        <div class="card-body">
            <?php 
            $achatModel = new Achat();
            $achatsRecents = $achatModel->getRecent(5);
            ?>
            <?php if (empty($achatsRecents)): ?>
                <p class="empty-message">Aucun achat récent</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Ville</th>
                                <th>Type de besoin</th>
                                <th>Quantité</th>
                                <th>Montant</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($achatsRecents as $achat): ?>
                                <tr>
                                    <td><?php echo date('d/m/Y H:i', strtotime($achat['date_achat'])); ?></td>
                                    <td><strong><?php echo htmlspecialchars($achat['ville_nom']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($achat['type_besoin']); ?></td>
                                    <td><?php echo number_format($achat['quantite'], 0, ',', ' ') . ' ' . $achat['unite']; ?></td>
                                    <td class="text-danger"><strong><?php echo number_format($achat['montant_total'], 0, ',', ' '); ?> MGA</strong></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Lien vers la page de récapitulation AJAX -->
<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-sync-alt"></i> Récapitulation dynamique</h2>
    </div>
    <div class="card-body text-center">
        <p>Accédez à la page de récapitulation avec actualisation AJAX en temps réel</p>
        <a href="/recapitulation" class="btn btn-primary">
            <i class="fas fa-chart-pie"></i> Voir la récapitulation
        </a>
    </div>
</div>

<?php
$content = ob_get_clean();

// Render the layout
include __DIR__ . '/layout.php';

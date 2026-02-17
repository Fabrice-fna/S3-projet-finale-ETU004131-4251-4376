<?php

$page = 'achats';
$title = 'Achats';

ob_start();
?>

<!-- Page Header -->
<div class="page-header">
    <div class="header-content">
        <h1><i class="fas fa-shopping-cart"></i> Achats</h1>
        <p>Gérez les achats de besoins avec les dons en argent</p>
    </div>
    <div class="header-actions">
        <a href="/achats/nouveau" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nouvel achat
        </a>
    </div>
</div>

<!-- Filtres -->
<div class="filters">
    <div class="filter-group">
        <label for="filterRegion">Filtrer par région:</label>
        <select id="filterRegion" onchange="filterAchats()">
            <option value="">Toutes les régions</option>
            <?php if (!empty($regions)): ?>
                <?php foreach ($regions as $region): ?>
                    <option value="<?php echo $region['id']; ?>"><?php echo htmlspecialchars($region['nom']); ?></option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select>
    </div>
    <div class="filter-group">
        <label for="filterVille">Filtrer par ville:</label>
        <select id="filterVille" onchange="filterAchats()">
            <option value="">Toutes les villes</option>
            <?php foreach ($villes as $ville): ?>
                <option value="<?php echo $ville['id']; ?>" data-region-id="<?php echo htmlspecialchars($ville['region_id'] ?? ''); ?>">
                    <?php echo htmlspecialchars($ville['nom']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
</div>

<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-card stat-info">
        <div class="stat-icon">
            <i class="fas fa-shopping-cart"></i>
        </div>
        <div class="stat-content">
            <h3><?php echo count($achats); ?></h3>
            <p>Achats enregistrés</p>
        </div>
    </div>
    <div class="stat-card stat-warning">
        <div class="stat-icon">
            <i class="fas fa-money-bill-wave"></i>
        </div>
        <div class="stat-content">
            <h3><?php 
                $total = 0;
                foreach ($achats as $a) $total += $a['montant_total'];
                echo number_format($total, 0, ',', ' ');
            ?></h3>
            <p>Total achats (MGA)</p>
        </div>
    </div>
</div>

<!-- Achats Table -->
<div class="card">
    <div class="card-body">
        <?php if (empty($achats)): ?>
            <div class="empty-state">
                <i class="fas fa-shopping-cart"></i>
                <h3>Aucun achat enregistré</h3>
                <p>Les achats de besoins avec les dons en argent apparaîtront ici</p>
                <a href="/achats/nouveau" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Faire un achat
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="data-table" id="achatsTable">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Ville</th>
                            <th>Type de besoin</th>
                            <th>Catégorie</th>
                            <th>Quantité</th>
                            <th>Prix unitaire</th>
                            <th>Montant total</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($achats as $achat): ?>
                            <tr data-ville="<?php echo $achat['ville_id']; ?>" data-region="<?php echo $achat['region_id'] ?? ''; ?>">
                                <td><?php echo date('d/m/Y H:i', strtotime($achat['date_achat'])); ?></td>
                                <td><strong><?php echo htmlspecialchars($achat['ville_nom']); ?></strong></td>
                                <td><?php echo htmlspecialchars($achat['type_besoin']); ?></td>
                                <td>
                                    <span class="badge badge-<?php 
                                        echo $achat['categorie'] === 'nature' ? 'success' : 'warning'; 
                                    ?>">
                                        <?php echo ucfirst($achat['categorie']); ?>
                                    </span>
                                </td>
                                <td><?php echo number_format($achat['quantite'], 0, ',', ' ') . ' ' . $achat['unite']; ?></td>
                                <td><?php echo number_format($achat['prix_unitaire'], 0, ',', ' '); ?> MGA</td>
                                <td class="text-success"><strong><?php echo number_format($achat['montant_total'], 0, ',', ' '); ?> MGA</strong></td>
                                <td>
                                    <button class="btn-icon btn-danger" onclick="deleteAchat(<?php echo $achat['id']; ?>)" title="Supprimer">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';

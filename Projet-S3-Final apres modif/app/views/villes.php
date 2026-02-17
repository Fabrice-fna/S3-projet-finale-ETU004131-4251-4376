<?php

$page = 'villes';
$title = 'Villes sinistrées';

ob_start();
?>

<!-- Page Header -->
<div class="page-header">
    <div class="header-content">
        <h1><i class="fas fa-city"></i> Villes sinistrées</h1>
        <p>Gérez les villes affectées par les catastrophes</p>
    </div>
    <div class="header-actions">
        <span class="badge badge-info">Liste statique (régions/villes préchargées)</span>
    </div>
</div>

<!-- Villes Grid -->
<div class="villes-grid">
    <?php if (empty($villes)): ?>
        <div class="empty-state">
            <i class="fas fa-city"></i>
            <h3>Aucune ville enregistrée</h3>
            <p>Les villes sont préchargées via <code>database.sql</code>. Importez la base puis rechargez la page.</p>
        </div>
    <?php else: ?>
        <?php foreach ($villes as $ville): ?>
            <div class="ville-card">
                <div class="ville-header">
                    <h3><?php echo htmlspecialchars($ville['nom']); ?></h3>
                    <div class="ville-actions"></div>
                </div>
                <?php if (!empty($ville['region_nom'])): ?>
                    <p class="ville-description"><strong>Région:</strong> <?php echo htmlspecialchars($ville['region_nom']); ?></p>
                <?php endif; ?>
                <?php if (!empty($ville['description'])): ?>
                    <p class="ville-description"><?php echo htmlspecialchars($ville['description']); ?></p>
                <?php endif; ?>
                <div class="ville-stats">
                    <div class="stat">
                        <span class="stat-value"><?php echo $ville['nb_besoins']; ?></span>
                        <span class="stat-label">Besoins</span>
                    </div>
                    <div class="stat">
                        <span class="stat-value"><?php echo number_format($ville['total_requis'] ?? 0, 0, ',', ' '); ?></span>
                        <span class="stat-label">Requis</span>
                    </div>
                    <div class="stat">
                        <span class="stat-value"><?php echo number_format($ville['total_attribue'] ?? 0, 0, ',', ' '); ?></span>
                        <span class="stat-label">Attribué</span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- (Formulaire d'ajout/suppression retiré : les villes sont choisies via listes déroulantes) -->

<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';

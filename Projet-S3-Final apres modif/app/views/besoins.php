<?php

$page = 'besoins';
$title = 'Besoins';

ob_start();
?>

<!-- Page Header -->
<div class="page-header">
    <div class="header-content">
        <h1><i class="fas fa-clipboard-list"></i> Besoins</h1>
        <p>Gérez les besoins des villes sinistrées</p>
    </div>
    <div class="header-actions">
        <button class="btn btn-primary" onclick="openModal('besoinModal')">
            <i class="fas fa-plus"></i> Nouveau besoin
        </button>
    </div>
</div>

<!-- Filters -->
<div class="filters">
    <div class="filter-group">
        <label for="filterRegion">Filtrer par région:</label>
        <select id="filterRegion" onchange="filterBesoins()">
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
        <select id="filterVille" onchange="filterBesoins()">
            <option value="">Toutes les villes</option>
            <?php foreach ($villes as $ville): ?>
                <option value="<?php echo $ville['id']; ?>" data-region-id="<?php echo htmlspecialchars($ville['region_id'] ?? ''); ?>"><?php echo htmlspecialchars($ville['nom']); ?></option>
            <?php endforeach; ?>
        </select>
    </div>
</div>

<!-- Besoins Table -->
<div class="card">
    <div class="card-body">
        <?php if (empty($besoins)): ?>
            <div class="empty-state">
                <i class="fas fa-clipboard-list"></i>
                <h3>Aucun besoin enregistré</h3>
                <p>Commencez par ajouter des besoins</p>
                <button class="btn btn-primary" onclick="openModal('besoinModal')">
                    <i class="fas fa-plus"></i> Ajouter un besoin
                </button>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="data-table" id="besoinsTable">
                    <thead>
                        <tr>
                            <th>Ville</th>
                            <th>Type</th>
                            <th>Catégorie</th>
                            <th>Quantité requise</th>
                            <th>Prix unitaire</th>
                            <th>Montant total</th>
                            <th>Attribué</th>
                            <th>Reste</th>
                            <th>Progression</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($besoins as $besoin): ?>
                            <?php 
                                $reste = $besoin['quantite_requise'] - $besoin['quantite_attribuee'];
                                $pourcentage = $besoin['quantite_requise'] > 0 
                                    ? round(($besoin['quantite_attribuee'] / $besoin['quantite_requise']) * 100, 1) 
                                    : 0;
                                $isArgent = ($besoin['categorie'] ?? '') === 'argent';
                                $montantTotal = !$isArgent ? $besoin['quantite_requise'] * $besoin['prix_unitaire'] : 0;
                            ?>
                            <tr data-ville="<?php echo $besoin['ville_id']; ?>" data-region="<?php echo $besoin['region_id'] ?? ''; ?>">
                                <td><strong><?php echo htmlspecialchars($besoin['ville_nom']); ?></strong></td>
                                <td><?php echo htmlspecialchars($besoin['type_nom']); ?></td>
                                <td>
                                    <span class="badge badge-<?php 
                                        echo $besoin['categorie'] === 'nature' ? 'success' : 
                                            ($besoin['categorie'] === 'materiau' ? 'warning' : 'info'); 
                                    ?>">
                                        <?php echo ucfirst($besoin['categorie']); ?>
                                    </span>
                                </td>
                                <td><?php echo number_format($besoin['quantite_requise'], 0, ',', ' ') . ' ' . $besoin['unite']; ?></td>
                                <td><?php echo $isArgent ? '-' : number_format($besoin['prix_unitaire'], 0, ',', ' ') . ' MGA'; ?></td>
                                <td class="text-info"><strong><?php echo $isArgent ? number_format($besoin['quantite_requise'], 0, ',', ' ') . ' MGA' : number_format($montantTotal, 0, ',', ' ') . ' MGA'; ?></strong></td>
                                <td><?php echo number_format($besoin['quantite_attribuee'], 0, ',', ' '); ?></td>
                                <td class="<?php echo $reste > 0 ? 'text-warning' : 'text-success'; ?>">
                                    <?php echo number_format($reste, 0, ',', ' '); ?>
                                </td>
                                <td>
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="width: <?php echo $pourcentage; ?>%"></div>
                                        <span class="progress-text"><?php echo $pourcentage; ?>%</span>
                                    </div>
                                </td>
                                <td>
                                    <button class="btn-icon" onclick="editBesoin(<?php echo $besoin['id']; ?>)" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn-icon btn-danger" onclick="deleteBesoin(<?php echo $besoin['id']; ?>)" title="Supprimer">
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

<!-- Modal: Ajouter/Modifier Besoin -->
<div id="besoinModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="besoinModalTitle"><i class="fas fa-clipboard-list"></i> Nouveau besoin</h2>
            <button class="modal-close" onclick="closeModal('besoinModal')">&times;</button>
        </div>
        <form id="besoinForm" onsubmit="saveBesoin(event)">
            <div class="modal-body">
                <input type="hidden" id="besoinId" name="id">
                <div class="form-group">
                    <label for="besoinRegion">Région *</label>
                    <select id="besoinRegion" name="region_id" required class="form-control" onchange="filterVillesByRegion('besoinRegion','besoinVille')">
                        <option value="">Sélectionner une région</option>
                        <?php if (!empty($regions)): ?>
                            <?php foreach ($regions as $region): ?>
                                <option value="<?php echo $region['id']; ?>"><?php echo htmlspecialchars($region['nom']); ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="besoinVille">Ville *</label>
                    <select id="besoinVille" name="ville_id" required class="form-control">
                        <option value="">Sélectionner une ville</option>
                        <?php foreach ($villes as $ville): ?>
                            <option value="<?php echo $ville['id']; ?>" data-region-id="<?php echo htmlspecialchars($ville['region_id'] ?? ''); ?>"><?php echo htmlspecialchars($ville['nom']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="besoinType">Type de besoin *</label>
                    <select id="besoinType" name="type_besoin_id" required class="form-control">
                        <option value="">Sélectionner un type</option>
                        <?php foreach ($types as $type): ?>
                            <option value="<?php echo $type['id']; ?>" data-categorie="<?php echo $type['categorie']; ?>" data-unite="<?php echo $type['unite']; ?>">
                                <?php echo htmlspecialchars($type['nom']); ?> (<?php echo $type['unite']; ?>) - <?php echo ucfirst($type['categorie']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="besoinQuantite">Quantité requise *</label>
                    <input type="number" id="besoinQuantite" name="quantite" required class="form-control" min="1" step="1" placeholder="Ex: 1000">
                </div>
                <div class="form-group">
                    <label for="besoinPrixUnitaire">Prix unitaire (MGA)</label>
                    <input type="number" id="besoinPrixUnitaire" name="prix_unitaire" class="form-control" min="0" step="100" placeholder="Auto">
                    <small class="form-text text-muted">Laissez vide pour utiliser le prix par défaut. Non applicable pour Argent.</small>
                </div>
                <div class="form-group">
                    <label for="besoinDescription">Description</label>
                    <textarea id="besoinDescription" name="description" class="form-control" rows="2" placeholder="Description optionnelle..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('besoinModal')">Annuler</button>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';

<?php

$page = 'attributions';
$title = 'Attributions';

ob_start();
?>

<!-- Page Header -->
<div class="page-header">
    <div class="header-content">
        <h1><i class="fas fa-handshake"></i> Attributions</h1>
        <p>Attribuez les dons aux besoins des villes sinistrées</p>
    </div>
    <div class="header-actions">
        <button class="btn btn-primary" onclick="openModal('attributionModal')" <?php echo (empty($besoins) || empty($dons)) ? 'disabled' : ''; ?>>
            <i class="fas fa-plus"></i> Nouvelle attribution
        </button>
    </div>
</div>

<?php if (empty($besoins) || empty($dons)): ?>
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle"></i>
        Pour créer une attribution, vous devez avoir au moins un besoin et un don disponible.
    </div>
<?php endif; ?>

<!-- Attributions Table -->
<div class="card">
    <div class="card-header">
        <h2>Historique des attributions</h2>
    </div>
    <div class="card-body">
        <?php if (empty($attributions)): ?>
            <div class="empty-state">
                <i class="fas fa-handshake"></i>
                <h3>Aucune attribution</h3>
                <p>Les attributions de dons aux besoins apparaîtront ici</p>
                <?php if (!empty($besoins) && !empty($dons)): ?>
                    <button class="btn btn-primary" onclick="openModal('attributionModal')">
                        <i class="fas fa-plus"></i> Créer une attribution
                    </button>
                <?php endif; ?>
            </div>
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
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($attributions as $attr): ?>
                            <tr>
                                <td><?php echo date('d/m/Y H:i', strtotime($attr['date_attribution'])); ?></td>
                                <td><strong><?php echo htmlspecialchars($attr['ville_nom']); ?></strong></td>
                                <td>
                                    <?php echo htmlspecialchars($attr['besoin_type']); ?>
                                    <span class="badge badge-<?php 
                                        echo isset($attr['categorie']) && $attr['categorie'] === 'nature' ? 'success' : 
                                            (isset($attr['categorie']) && $attr['categorie'] === 'materiau' ? 'warning' : 'info'); 
                                    ?>">
                                        <?php echo isset($attr['categorie']) ? ucfirst($attr['categorie']) : ''; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($attr['don_type']); ?>
                                    <small class="text-muted">de <?php echo htmlspecialchars($attr['source_don'] ?? ''); ?></small>
                                </td>
                                <td><?php echo number_format($attr['quantite_attribuee'], 0, ',', ' ') . ' ' . ($attr['unite'] ?? ''); ?></td>
                                <td>
                                    <button class="btn-icon btn-danger" onclick="deleteAttribution(<?php echo $attr['id']; ?>)" title="Supprimer">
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

<!-- Modal: Nouvelle Attribution -->
<div id="attributionModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2><i class="fas fa-handshake"></i> Nouvelle attribution</h2>
            <button class="modal-close" onclick="closeModal('attributionModal')">&times;</button>
        </div>
        <form id="attributionForm" onsubmit="saveAttribution(event)">
            <div class="modal-body">
                <div class="form-group">
                    <label for="attrBesoin">Besoins non satisfaits *</label>
                    <select id="attrBesoin" name="besoin_id" required class="form-control" onchange="updateDonOptions()">
                        <option value="">Sélectionner un besoin</option>
                        <?php foreach ($besoins as $besoin): ?>
                            <?php 
                                $reste = $besoin['quantite_requise'] - $besoin['quantite_attribuee'];
                            ?>
                            <option value="<?php echo $besoin['id']; ?>" data-reste="<?php echo $reste; ?>" data-type="<?php echo $besoin['type_besoin_id']; ?>">
                                <?php echo htmlspecialchars($besoin['ville_nom']); ?> - <?php echo htmlspecialchars($besoin['type_nom']); ?> (Reste: <?php echo number_format($reste, 0, ',', ' '); ?> <?php echo $besoin['unite']; ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="attrDon">Dons disponibles *</label>
                    <select id="attrDon" name="don_id" required class="form-control" onchange="updateMaxQuantite()">
                        <option value="">Sélectionner un don</option>
                        <?php foreach ($dons as $don): ?>
                            <option value="<?php echo $don['id']; ?>" data-disponible="<?php echo $don['disponible']; ?>" data-type="<?php echo $don['type_besoin_id']; ?>">
                                <?php echo htmlspecialchars($don['type_nom']); ?> - <?php echo htmlspecialchars($don['source_don']); ?> (Disponible: <?php echo number_format($don['disponible'], 0, ',', ' '); ?> <?php echo $don['unite']; ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="attrQuantite">Quantité à attribuer *</label>
                    <input type="number" id="attrQuantite" name="quantite" required class="form-control" min="1" step="1" placeholder="Quantité">
                    <small class="form-hint" id="quantiteHint"></small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('attributionModal')">Annuler</button>
                <button type="submit" class="btn btn-primary">Attribuer</button>
            </div>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';

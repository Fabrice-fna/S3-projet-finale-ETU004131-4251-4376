<?php

$page = 'dons';
$title = 'Dons';

ob_start();
?>

<!-- Page Header -->
<div class="page-header">
    <div class="header-content">
        <h1><i class="fas fa-gift"></i> Dons collectés</h1>
        <p>Gérez les dons reçus pour les sinistrés</p>
    </div>
    <div class="header-actions">
        <button class="btn btn-primary" onclick="openModal('donModal')">
            <i class="fas fa-plus"></i> Nouveau don
        </button>
    </div>
</div>

<!-- Dons Table -->
<div class="card">
    <div class="card-body">
        <?php if (empty($dons)): ?>
            <div class="empty-state">
                <i class="fas fa-gift"></i>
                <h3>Aucun don enregistré</h3>
                <p>Commencez par ajouter des dons</p>
                <button class="btn btn-primary" onclick="openModal('donModal')">
                    <i class="fas fa-plus"></i> Ajouter un don
                </button>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Catégorie</th>
                            <th>Quantité</th>
                            <th>Attribué</th>
                            <th>Disponible</th>
                            <th>Source</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dons as $don): ?>
                            <?php 
                                $disponible = $don['quantite'] - $don['quantite_attribuee'];
                            ?>
                            <tr>
                                <td><?php echo date('d/m/Y', strtotime($don['date_reception'])); ?></td>
                                <td><strong><?php echo htmlspecialchars($don['type_nom']); ?></strong></td>
                                <td>
                                    <span class="badge badge-<?php 
                                        echo $don['categorie'] === 'nature' ? 'success' : 
                                            ($don['categorie'] === 'materiau' ? 'warning' : 'info'); 
                                    ?>">
                                        <?php echo ucfirst($don['categorie']); ?>
                                    </span>
                                </td>
                                <td><?php echo number_format($don['quantite'], 0, ',', ' ') . ' ' . $don['unite']; ?></td>
                                <td><?php echo number_format($don['quantite_attribuee'], 0, ',', ' '); ?></td>
                                <td class="<?php echo $disponible > 0 ? 'text-success' : 'text-muted'; ?>">
                                    <?php echo number_format($disponible, 0, ',', ' '); ?>
                                </td>
                                <td><?php echo htmlspecialchars($don['source_don']); ?></td>
                                <td><?php echo htmlspecialchars($don['description'] ?? '-'); ?></td>
                                <td>
                                    <?php 
                                    $disponible = $don['quantite'] - $don['quantite_attribuee'];
                                    // On peut vendre si:
                                    // 1. Ce n'est pas déjà de l'argent
                                    // 2. Il y a une quantité disponible
                                    $peutVendre = $don['categorie'] !== 'argent' && $disponible > 0;
                                    ?>
                                    <?php if ($peutVendre): ?>
                                        <button class="btn btn-warning btn-sm" 
                                                onclick="openVenteDonModal(<?php echo $don['id']; ?>, <?php echo htmlspecialchars($disponible); ?>, '<?php echo htmlspecialchars($don['unite']); ?>', '<?php echo htmlspecialchars($don['type_nom']); ?>', '<?php echo htmlspecialchars($don['prix_unitaire'] ?? ''); ?>')">
                                            <i class="fas fa-coins"></i> Vendre
                                        </button>
                                    <?php endif; ?>
                                    <button class="btn-icon btn-danger" onclick="deleteDon(<?php echo $don['id']; ?>)" title="Supprimer">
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

<!-- Modal: Vendre Don -->
<div id="venteDonModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2><i class="fas fa-coins"></i> Vendre un don (conversion en argent)</h2>
            <button class="modal-close" onclick="closeModal('venteDonModal')">&times;</button>
        </div>
        <form id="venteDonForm" onsubmit="vendreDon(event)">
            <div class="modal-body">
                <input type="hidden" id="venteDonId" name="don_id" />

                <div class="alert alert-info" style="margin-bottom: 12px;">
                    <strong id="venteDonTitre">Don</strong><br>
                    <small>Règle: seule la quantité <strong>disponible</strong> (reste) peut être vendue.</small>
                </div>

                <div class="form-group">
                    <label for="venteQuantite">Quantité à vendre *</label>
                    <input type="number" id="venteQuantite" name="quantite" required class="form-control" min="1" step="1">
                    <small id="venteQuantiteHint" class="text-muted"></small>
                </div>

                <div class="form-group">
                    <label>Prix unitaire statique (MGA)</label>
                    <input type="text" id="ventePrixUnitaireStatic" class="form-control" readonly>
                    <small class="text-muted">Ce prix vient de <code>types_besoins.prix_unitaire</code>.</small>
                </div>

                <div class="form-group">
                    <label for="ventePourcentage">Pourcentage de décote (%) *</label>
                    <input type="number" id="ventePourcentage" name="pourcentage" required class="form-control" min="0" max="100" step="1" value="10">
                    <small class="text-muted">Entrez le pourcentage de décote (ex: 10 pour 10%)</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('venteDonModal')">Annuler</button>
                <button type="submit" class="btn btn-warning">Vendre</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Ajouter Don -->
<div id="donModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2><i class="fas fa-gift"></i> Nouveau don</h2>
            <button class="modal-close" onclick="closeModal('donModal')">&times;</button>
        </div>
        <form id="donForm" onsubmit="saveDon(event)">
            <div class="modal-body">
                <div class="form-group">
                    <label for="donType">Type de don *</label>
                    <select id="donType" name="type_besoin_id" required class="form-control">
                        <option value="">Sélectionner un type</option>
                        <?php foreach ($types as $type): ?>
                            <option value="<?php echo $type['id']; ?>" data-unite="<?php echo $type['unite']; ?>">
                                <?php echo htmlspecialchars($type['nom']); ?> (<?php echo $type['unite']; ?>) - <?php echo ucfirst($type['categorie']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="donQuantite">Quantité *</label>
                    <input type="number" id="donQuantite" name="quantite" required class="form-control" min="1" step="1" placeholder="Ex: 500">
                </div>
                <div class="form-group">
                    <label for="donSource">Source du don *</label>
                    <input type="text" id="donSource" name="source_don" required class="form-control" placeholder="Ex: Croix-Rouge, particulier, entreprise...">
                </div>
                <div class="form-group">
                    <label for="donDate">Date de réception *</label>
                    <input type="date" id="donDate" name="date_reception" required class="form-control" value="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="form-group">
                    <label for="donDescription">Description</label>
                    <textarea id="donDescription" name="description" class="form-control" rows="2" placeholder="Description optionnelle..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('donModal')">Annuler</button>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';

<?php

$page = 'achats';
$title = 'Nouvel achat';

ob_start();
?>

<!-- Page Header -->
<div class="page-header">
    <div class="header-content">
        <h1><i class="fas fa-shopping-cart"></i> Nouvel achat</h1>
        <p>Acheter des besoins en nature ou matériaux avec les dons en argent</p>
    </div>
    <div class="header-actions">
        <a href="/achats" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>
</div>

<!-- Funds Info -->
<div class="alert alert-info">
    <i class="fas fa-info-circle"></i>
    <div>
        <strong>Fonds disponibles:</strong> <span id="fondsDisponibles"><?php echo number_format($totalDisponible, 0, ',', ' '); ?></span> MGA
        <button type="button" class="btn btn-sm btn-info" onclick="refreshFonds()" style="margin-left: 10px;">
            <i class="fas fa-sync-alt"></i> Actualiser
        </button>
    </div>
</div>

<div class="dashboard-grid">
    <!-- Purchase Form -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-cart-plus"></i> Formulaire d'achat</h2>
        </div>
        <div class="card-body">
            <form id="achatForm" onsubmit="saveAchat(event)">
                <div class="form-group">
                    <label for="achatRegion">Région *</label>
                    <select id="achatRegion" name="region_id" required class="form-control" onchange="filterVillesByRegion('achatRegion','achatVille'); resetAchatBesoins();">
                        <option value="">Sélectionner une région</option>
                        <?php if (!empty($regions)): ?>
                            <?php foreach ($regions as $region): ?>
                                <option value="<?php echo $region['id']; ?>"><?php echo htmlspecialchars($region['nom']); ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="achatVille">Ville *</label>
                    <select id="achatVille" name="ville_id" required class="form-control" onchange="loadBesoins()">
                        <option value="">Sélectionner une ville</option>
                        <?php foreach ($villes as $ville): ?>
                            <option value="<?php echo $ville['id']; ?>" data-region-id="<?php echo htmlspecialchars($ville['region_id'] ?? ''); ?>"><?php echo htmlspecialchars($ville['nom']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="achatBesoin">Besoin à acheter *</label>
                    <select id="achatBesoin" name="besoin_id" required class="form-control" onchange="updatePrix()" disabled>
                        <option value="">Sélectionner d'abord une ville</option>
                    </select>
                    <small class="form-text text-muted">Seuls les besoins en nature ou matériaux avec prix unitaire sont affichés</small>
                </div>
                
                <div id="besoinInfo" class="alert alert-warning" style="display: none;">
                    <div><strong>Prix unitaire:</strong> <span id="prixUnitaireDisplay">0</span> MGA</div>
                    <div><strong>Quantité requise:</strong> <span id="quantiteRequiseDisplay">0</span></div>
                    <div><strong>Déjà attribué:</strong> <span id="quantiteAttribueeDisplay">0</span></div>
                    <div><strong>Restant:</strong> <span id="resteDisplay">0</span></div>
                </div>
                
                <div class="form-group">
                    <label for="achatQuantite">Quantité à acheter *</label>
                    <input type="number" id="achatQuantite" name="quantite" required class="form-control" min="1" step="1" placeholder="Ex: 100" oninput="calculateMontant()">
                </div>
                
                <div class="form-group">
                    <label>Montant total estimé:</label>
                    <div class="montant-afficheur">
                        <span id="montantTotal">0</span> MGA
                    </div>
                </div>
                
                <div id="errorMessage" class="alert alert-danger" style="display: none;"></div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="window.location.href='/achats'">Annuler</button>
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        <i class="fas fa-check"></i> Confirmer l'achat
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Dons en Argent Disponibles -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-money-bill-wave"></i> Dons en argent disponibles</h2>
        </div>
        <div class="card-body">
            <?php if (empty($donsArgent)): ?>
                <div class="empty-message">
                    <i class="fas fa-exclamation-triangle"></i>
                    <p>Aucun don en argent disponible</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Source</th>
                                <th>Reçu</th>
                                <th>Attribué</th>
                                <th>Disponible</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($donsArgent as $don): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($don['source_don']); ?></td>
                                    <td><?php echo number_format($don['quantite'], 0, ',', ' '); ?></td>
                                    <td><?php echo number_format($don['quantite_attribuee'], 0, ',', ' '); ?></td>
                                    <td class="text-success"><strong><?php echo number_format($don['disponible'], 0, ',', ' '); ?></strong></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr class="total-row">
                                <td colspan="3"><strong>Total disponible</strong></td>
                                <td class="text-success"><strong><?php echo number_format($totalDisponible, 0, ',', ' '); ?> MGA</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
let currentPrixUnitaire = 0;
let currentReste = 0;

function resetAchatBesoins() {
    const villeSelect = document.getElementById('achatVille');
    const besoinSelect = document.getElementById('achatBesoin');
    if (villeSelect) villeSelect.value = '';
    if (besoinSelect) {
        besoinSelect.innerHTML = '<option value="">Sélectionner d\'abord une ville</option>';
        besoinSelect.disabled = true;
    }
    document.getElementById('besoinInfo').style.display = 'none';
    document.getElementById('achatQuantite').value = '';
    document.getElementById('montantTotal').value = '';
    currentPrixUnitaire = 0;
    currentReste = 0;
}

function loadBesoins() {
    const villeId = document.getElementById('achatVille').value;
    const besoinSelect = document.getElementById('achatBesoin');
    
    if (!villeId) {
        besoinSelect.innerHTML = '<option value="">Sélectionner d\'abord une ville</option>';
        besoinSelect.disabled = true;
        document.getElementById('besoinInfo').style.display = 'none';
        return;
    }
    
    // Charger les besoins via AJAX
    fetch('/api/achats/besoins?ville_id=' + villeId)
        .then(response => response.json())
        .then(data => {
            besoinSelect.innerHTML = '<option value="">Sélectionner un besoin</option>';
            
            if (data.length === 0) {
                besoinSelect.innerHTML = '<option value="">Aucun besoin achetable dans cette ville</option>';
                besoinSelect.disabled = true;
                return;
            }
            
            data.forEach(function(besoin) {
                const option = document.createElement('option');
                option.value = besoin.id;
                option.textContent = besoin.type_nom + ' (' + besoin.unite + ') - Restant: ' + besoin.reste;
                option.dataset.prix = besoin.prix_unitaire;
                option.dataset.reste = besoin.reste;
                option.dataset.requise = besoin.quantite_requise;
                option.dataset.attribuee = besoin.quantite_attribuee;
                option.dataset.unite = besoin.unite;
                besoinSelect.appendChild(option);
            });
            
            besoinSelect.disabled = false;
        })
        .catch(error => {
            console.error('Erreur:', error);
            showError('Erreur lors du chargement des besoins');
        });
}

function updatePrix() {
    const besoinSelect = document.getElementById('achatBesoin');
    const selectedOption = besoinSelect.options[besoinSelect.selectedIndex];
    
    if (!besoinSelect.value) {
        document.getElementById('besoinInfo').style.display = 'none';
        currentPrixUnitaire = 0;
        currentReste = 0;
        return;
    }
    
    currentPrixUnitaire = parseFloat(selectedOption.dataset.prix) || 0;
    currentReste = parseFloat(selectedOption.dataset.reste) || 0;
    
    document.getElementById('prixUnitaireDisplay').textContent = currentPrixUnitaire.toLocaleString();
    document.getElementById('quantiteRequiseDisplay').textContent = parseFloat(selectedOption.dataset.requise).toLocaleString() + ' ' + selectedOption.dataset.unite;
    document.getElementById('quantiteAttribueeDisplay').textContent = parseFloat(selectedOption.dataset.attribuee).toLocaleString();
    document.getElementById('resteDisplay').textContent = currentReste.toLocaleString() + ' ' + selectedOption.dataset.unite;
    
    document.getElementById('besoinInfo').style.display = 'block';
    calculateMontant();
}

function calculateMontant() {
    const quantite = parseFloat(document.getElementById('achatQuantite').value) || 0;
    const montant = quantite * currentPrixUnitaire;
    
    document.getElementById('montantTotal').textContent = montant.toLocaleString();
    
    // Vérifier si suffisant
    const disponible = <?php echo $totalDisponible; ?>;
    const errorDiv = document.getElementById('errorMessage');
    const submitBtn = document.getElementById('submitBtn');
    
    if (montant > disponible && quantite > 0) {
        errorDiv.textContent = 'Fonds insuffisants! Montant: ' + montant.toLocaleString() + ' MGA, Disponible: ' + disponible.toLocaleString() + ' MGA';
        errorDiv.style.display = 'block';
        submitBtn.disabled = true;
    } else if (quantite > currentReste) {
        errorDiv.textContent = 'Quantité excède le besoin! Restant: ' + currentReste;
        errorDiv.style.display = 'block';
        submitBtn.disabled = true;
    } else {
        errorDiv.style.display = 'none';
        submitBtn.disabled = false;
    }
}

function saveAchat(event) {
    event.preventDefault();
    
    const formData = {
        ville_id: document.getElementById('achatVille').value,
        besoin_id: document.getElementById('achatBesoin').value,
        quantite: document.getElementById('achatQuantite').value
    };
    
    fetch('/api/achats', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(formData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Achat enregistré avec succès!', 'success');
            setTimeout(function() {
                window.location.href = '/achats';
            }, 1500);
        } else {
            showError(data.message || 'Erreur lors de l\'enregistrement');
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        showError('Erreur lors de l\'enregistrement');
    });
}

function refreshFonds() {
    fetch('/api/achats/verifier-fonds')
        .then(response => response.json())
        .then(data => {
            document.getElementById('fondsDisponibles').textContent = data.disponible.toLocaleString();
            calculateMontant();
        })
        .catch(error => {
            console.error('Erreur:', error);
        });
}

function showError(message) {
    const errorDiv = document.getElementById('errorMessage');
    errorDiv.textContent = message;
    errorDiv.style.display = 'block';
}

function showToast(message, type) {
    const toast = document.createElement('div');
    toast.className = 'toast toast-' + type;
    toast.innerHTML = '<i class="fas fa-' + (type === 'success' ? 'check' : 'exclamation') + '-circle"></i> ' + message;
    
    const container = document.getElementById('toastContainer');
    container.appendChild(toast);
    
    setTimeout(function() {
        toast.classList.add('show');
    }, 10);
    
    setTimeout(function() {
        toast.classList.remove('show');
        setTimeout(function() {
            toast.remove();
        }, 300);
    }, 3000);
}
</script>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';

<?php

$page = 'recapitulation';
$title = 'Récapitulation';

ob_start();
?>

<!-- Page Header -->
<div class="page-header">
    <div class="header-content">
        <h1><i class="fas fa-chart-pie"></i> Récapitulation dynamique</h1>
        <p>Statistiques en temps réel avec actualisation AJAX</p>
    </div>
    <div class="header-actions">
        <button class="btn btn-primary" onclick="refreshStats()" id="refreshBtn">
            <i class="fas fa-sync-alt"></i> Actualiser
        </button>
    </div>
</div>

<!-- Loading Indicator -->
<div id="loadingIndicator" class="loading-spinner" style="display: none;">
    <div class="spinner"></div>
    <p>Chargement des données...</p>
</div>

<!-- Stats Cards -->
<div class="stats-grid" id="statsContainer">
    <div class="stat-card stat-primary">
        <div class="stat-icon">
            <i class="fas fa-city"></i>
        </div>
        <div class="stat-content">
            <h3 id="nbVilles">0</h3>
            <p>Villes sinistrées</p>
        </div>
    </div>
    
    <div class="stat-card stat-warning">
        <div class="stat-icon">
            <i class="fas fa-clipboard-list"></i>
        </div>
        <div class="stat-content">
            <h3 id="totalBesoinsMontant">0 MGA</h3>
            <p>Total des besoins</p>
        </div>
    </div>
    
    <div class="stat-card stat-success">
        <div class="stat-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-content">
            <h3 id="totalBesoinsSatisfait">0 MGA</h3>
            <p>Besoins satisfaits</p>
        </div>
    </div>
    
    <div class="stat-card stat-info">
        <div class="stat-icon">
            <i class="fas fa-money-bill-wave"></i>
        </div>
        <div class="stat-content">
            <h3 id="totalDonsArgent">0 MGA</h3>
            <p>Dons argent reçus</p>
        </div>
    </div>
    
    <div class="stat-card stat-secondary">
        <div class="stat-icon">
            <i class="fas fa-hand-holding-usd"></i>
        </div>
        <div class="stat-content">
            <h3 id="donsArgentDispatch">0 MGA</h3>
            <p>Dons dispatchés</p>
        </div>
    </div>
    


    <div class="stat-card stat-secondary">
        <div class="stat-icon">
            <i class="fas fa-wallet"></i>
        </div>
        <div class="stat-content">
            <h3 id="argentDisponible">0 MGA</h3>
            <p>Argent disponible</p>
        </div>
    </div>
    <div class="stat-card stat-danger">
        <div class="stat-icon">
            <i class="fas fa-shopping-cart"></i>
        </div>
        <div class="stat-content">
            <h3 id="totalAchats">0 MGA</h3>
            <p>Achats réalisés</p>
        </div>
    </div>
</div>

<!-- Detailed Stats -->
<div class="dashboard-grid">
    <!-- Vue détaillée -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-list"></i> Détails</h2>
        </div>
        <div class="card-body">
            <table class="data-table">
                <tbody>
                    <tr>
                        <td><strong>Nombre de villes</strong></td>
                        <td id="detailNbVilles">-</td>
                    </tr>
                    <tr>
                        <td><strong>Nombre de besoins</strong></td>
                        <td id="detailNbBesoins">-</td>
                    </tr>
                    <tr>
                        <td><strong>Nombre de dons</strong></td>
                        <td id="detailNbDons">-</td>
                    </tr>
                    <tr>
                        <td><strong>Nombre d'attributions</strong></td>
                        <td id="detailNbAttributions">-</td>
                    </tr>
                    <tr>
                        <td><strong>Nombre d'achats</strong></td>
                        <td id="detailNbAchats">-</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Comparaison -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-balance-scale"></i> Comparaison</h2>
        </div>
        <div class="card-body">
            <table class="data-table">
                <tbody>
                    <tr>
                        <td><strong>Dons argent disponibles</strong></td>
                        <td id="donsArgentDispo" class="text-success">-</td>
                    </tr>
                    <tr>
                        <td><strong>Taux de satisfaction</strong></td>
                        <td id="tauxSatisfaction">-</td>
                    </tr>
                    <tr>
                        <td><strong>Ratio achats/dons</strong></td>
                        <td id="ratioAchats">-</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Last Update -->
<div class="alert alert-info">
    <i class="fas fa-clock"></i>
    <span>Dernière actualisation: <strong id="lastUpdate">-</strong></span>
</div>

<script>
let isLoading = false;

function refreshStats() {
    if (isLoading) return;
    
    isLoading = true;
    const refreshBtn = document.getElementById('refreshBtn');
    const loadingIndicator = document.getElementById('loadingIndicator');
    const statsContainer = document.getElementById('statsContainer');
    
    refreshBtn.disabled = true;
    loadingIndicator.style.display = 'block';
    statsContainer.style.opacity = '0.5';
    
    fetch('/api/stats')
        .then(response => response.json())
        .then(data => {
            // Update stats cards
            document.getElementById('nbVilles').textContent = data.nb_villes || 0;
            document.getElementById('totalBesoinsMontant').textContent = formatNumber(data.total_besoins_montant || 0) + ' MGA';
            document.getElementById('totalBesoinsSatisfait').textContent = formatNumber(data.total_besoins_satisfait_montant || 0) + ' MGA';
            document.getElementById('totalDonsArgent').textContent = formatNumber(data.total_dons_argent || 0) + ' MGA';
            document.getElementById('donsArgentDispatch').textContent = formatNumber(data.total_dons_argent_dispatch || 0) + ' MGA';
            document.getElementById('totalAchats').textContent = formatNumber(data.total_achats || 0) + ' MGA';
            // Argent disponible = dons argent - achats
            const dispo = (data.total_dons_argent || 0) - (data.total_achats || 0);
            document.getElementById('argentDisponible').textContent = formatNumber(dispo) + ' MGA';
            
            // Update details
            document.getElementById('detailNbVilles').textContent = data.nb_villes || 0;
            document.getElementById('detailNbBesoins').textContent = data.nb_besoins || 0;
            document.getElementById('detailNbDons').textContent = data.nb_dons || 0;
            document.getElementById('detailNbAttributions').textContent = data.nb_attributions || 0;
            document.getElementById('detailNbAchats').textContent = data.nb_achats || 0;
            
            // Update comparison
            document.getElementById('donsArgentDispo').textContent = formatNumber(data.dons_argent_disponible || 0) + ' MGA';
            
            // Calculate rates
            const tauxSatisfaction = data.total_besoins_montant > 0 
                ? ((data.total_besoins_satisfait_montant / data.total_besoins_montant) * 100).toFixed(1) + '%'
                : '0%';
            document.getElementById('tauxSatisfaction').textContent = tauxSatisfaction;
            
            const ratioAchats = data.total_dons_argent > 0 
                ? ((data.total_achats / data.total_dons_argent) * 100).toFixed(1) + '%'
                : '0%';
            document.getElementById('ratioAchats').textContent = ratioAchats;
            
            // Update timestamp
            const now = new Date();
            document.getElementById('lastUpdate').textContent = now.toLocaleString('fr-FR');
            
            // Show success
            showToast('Données actualisées avec succès', 'success');
        })
        .catch(error => {
            console.error('Erreur:', error);
            showToast('Erreur lors de l\'actualisation', 'error');
        })
        .finally(() => {
            isLoading = false;
            refreshBtn.disabled = false;
            loadingIndicator.style.display = 'none';
            statsContainer.style.opacity = '1';
        });
}

function formatNumber(num) {
    return new Intl.NumberFormat('fr-FR').format(Math.round(num));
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

// Auto-refresh every 30 seconds
setInterval(refreshStats, 30000);

// Initial load
document.addEventListener('DOMContentLoaded', refreshStats);
</script>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';

function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
        
        const form = modal.querySelector('form');
        if (form) {
            form.reset();
        }
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = '';
    }
}

document.addEventListener('click', function(e) {
    if (e.target.classList.contains('modal')) {
        e.target.classList.remove('active');
        document.body.style.overflow = '';
    }
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const activeModal = document.querySelector('.modal.active');
        if (activeModal) {
            activeModal.classList.remove('active');
            document.body.style.overflow = '';
        }
    }
});

function showToast(message, type = 'info') {
    const container = document.getElementById('toastContainer');
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.innerHTML = `
        <i class="fas fa-${getToastIcon(type)}"></i>
        <span>${message}</span>
        <button class="toast-close" onclick="this.parentElement.remove()">
            <i class="fas fa-times"></i>
        </button>
    `;
    container.appendChild(toast);
    
    setTimeout(() => {
        toast.remove();
    }, 5000);
}

function getToastIcon(type) {
    const icons = {
        success: 'check-circle',
        error: 'exclamation-circle',
        warning: 'exclamation-triangle',
        info: 'info-circle'
    };
    return icons[type] || 'info-circle';
}

function toggleNavbar() {
    const menu = document.getElementById('navbarMenu');
    menu.classList.toggle('active');
}

function editVille(id, nom, description) {
    document.getElementById('villeId').value = id;
    document.getElementById('villeNom').value = nom;
    document.getElementById('villeDescription').value = description || '';
    document.getElementById('villeModalTitle').innerHTML = '<i class="fas fa-edit"></i> Modifier la ville';
    openModal('villeModal');
}

function saveVille(e) {
    e.preventDefault();
    
    const id = document.getElementById('villeId').value;
    const nom = document.getElementById('villeNom').value;
    const description = document.getElementById('villeDescription').value;
    
    const url = id ? `/villes/${id}` : '/villes';
    const method = id ? 'POST' : 'POST';
    
    fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `nom=${encodeURIComponent(nom)}&description=${encodeURIComponent(description)}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            closeModal('villeModal');
            setTimeout(() => window.location.reload(), 1000);
        } else {
            showToast(data.message, 'error');
        }
    })
    .catch(error => {
        showToast('Erreur lors de l\'enregistrement', 'error');
        console.error('Error:', error);
    });
}

function deleteVille(id) {
    if (!confirm('Êtes-vous sûr de vouloir supprimer cette ville? Cette action supprimera également tous les besoins associés.')) {
        return;
    }
    
    fetch(`/villes/${id}`, {
        method: 'DELETE'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            setTimeout(() => window.location.reload(), 1000);
        } else {
            showToast(data.message, 'error');
        }
    })
    .catch(error => {
        showToast('Erreur lors de la suppression', 'error');
        console.error('Error:', error);
    });
}

function filterBesoins() {
    const regionId = document.getElementById('filterRegion') ? document.getElementById('filterRegion').value : '';
    const villeId = document.getElementById('filterVille').value;
    const rows = document.querySelectorAll('#besoinsTable tbody tr');

    // Si on filtre par région, on limite aussi les options de ville
    if (document.getElementById('filterRegion') && document.getElementById('filterVille')) {
        filterVillesByRegion('filterRegion', 'filterVille', true);
    }
    
    rows.forEach(row => {
        const matchRegion = !regionId || row.dataset.region === regionId;
        const matchVille = !villeId || row.dataset.ville === villeId;
        if (matchRegion && matchVille) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

/**
 * Filtrer un <select> de villes en fonction d'un <select> de régions.
 * - Si keepCurrent=false, on réinitialise la ville si elle n'appartient pas à la région.
 */
function filterVillesByRegion(regionSelectId, villeSelectId, keepCurrent = false) {
    const regionSelect = document.getElementById(regionSelectId);
    const villeSelect = document.getElementById(villeSelectId);
    if (!regionSelect || !villeSelect) return;

    const regionId = regionSelect.value;
    const currentVille = villeSelect.value;
    let currentIsValid = false;

    Array.from(villeSelect.options).forEach(opt => {
        if (!opt.value) {
            opt.hidden = false;
            return;
        }
        const optRegion = opt.getAttribute('data-region-id');
        const visible = !regionId || optRegion === regionId;
        opt.hidden = !visible;
        if (visible && opt.value === currentVille) currentIsValid = true;
    });

    if (!keepCurrent && currentVille && !currentIsValid) {
        villeSelect.value = '';
    }
}

function saveBesoin(e) {
    e.preventDefault();
    
    const id = document.getElementById('besoinId').value;
    const ville_id = document.getElementById('besoinVille').value;
    const type_besoin_id = document.getElementById('besoinType').value;
    const quantite = document.getElementById('besoinQuantite').value;
    const prixInput = document.getElementById('besoinPrixUnitaire');
    const selectedOpt = document.querySelector('#besoinType option:checked');
    const categorie = selectedOpt ? selectedOpt.dataset.categorie : '';
    // Utiliser le prix entré par l'utilisateur, ou le prix par défaut si vide
    let prix_unitaire = prixInput.value.replace(/\s/g, '') || (selectedOpt ? selectedOpt.dataset.prix : '');
    const description = document.getElementById('besoinDescription').value;

    // Argent: pas de prix unitaire
    if (categorie === 'argent') {
        prix_unitaire = '';
    }
    
    // Valider que le prix est un nombre positif pour les autres catégories
    if (categorie !== 'argent' && prix_unitaire && Number(prix_unitaire) <= 0) {
        showToast('Le prix unitaire doit être supérieur à 0', 'error');
        return;
    }

    const url = '/besoins';
    
    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `ville_id=${encodeURIComponent(ville_id)}&type_besoin_id=${encodeURIComponent(type_besoin_id)}&quantite=${encodeURIComponent(quantite)}&prix_unitaire=${encodeURIComponent(prix_unitaire)}&description=${encodeURIComponent(description)}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            closeModal('besoinModal');
            setTimeout(() => window.location.reload(), 1000);
        } else {
            showToast(data.message, 'error');
        }
    })
    .catch(error => {
        showToast('Erreur lors de l\'enregistrement', 'error');
        console.error('Error:', error);
    });
}

function deleteBesoin(id) {
    if (!confirm('Êtes-vous sûr de vouloir supprimer ce besoin?')) {
        return;
    }
    
    showToast('Fonctionnalité en cours', 'info');
}

function saveDon(e) {
    e.preventDefault();
    
    const type_besoin_id = document.getElementById('donType').value;
    const quantite = document.getElementById('donQuantite').value;
    const source_don = document.getElementById('donSource').value;
    const date_reception = document.getElementById('donDate').value;
    const description = document.getElementById('donDescription').value;
    
    fetch('/dons', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `type_besoin_id=${encodeURIComponent(type_besoin_id)}&quantite=${encodeURIComponent(quantite)}&source_don=${encodeURIComponent(source_don)}&date_reception=${encodeURIComponent(date_reception)}&description=${encodeURIComponent(description)}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            closeModal('donModal');
            setTimeout(() => window.location.reload(), 1000);
        } else {
            showToast(data.message, 'error');
        }
    })
    .catch(error => {
        showToast('Erreur lors de l\'enregistrement', 'error');
        console.error('Error:', error);
    });
}

function deleteDon(id) {
    if (!confirm('Êtes-vous sûr de vouloir supprimer ce don?')) {
        return;
    }
    
    fetch(`/dons/${id}`, {
        method: 'DELETE'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            setTimeout(() => window.location.reload(), 1000);
        } else {
            showToast(data.message, 'error');
        }
    })
    .catch(error => {
        showToast('Erreur lors de la suppression', 'error');
        console.error('Error:', error);
    });
}

// =============================================
// VENTE DON -> ARGENT
// =============================================

function openVenteDonModal(donId, maxDisponible, unite, typeNom, prixUnitaire) {
    document.getElementById('venteDonId').value = donId;
    const qte = document.getElementById('venteQuantite');
    qte.value = '';
    qte.min = 0.01;
    qte.max = maxDisponible;
    qte.step = 0.01;
    document.getElementById('venteQuantiteHint').textContent = `Maximum disponible: ${Number(maxDisponible).toLocaleString()} ${unite}`;

    const puInput = document.getElementById('ventePrixUnitaireStatic');
    puInput.value = prixUnitaire ? `${Number(prixUnitaire).toLocaleString()} MGA / ${unite}` : 'N/A';

    document.getElementById('venteDonTitre').textContent = `Don #${donId} - ${typeNom}`;
    openModal('venteDonModal');
}

function vendreDon(e) {
    e.preventDefault();

    const donId = document.getElementById('venteDonId').value;
    const quantite = document.getElementById('venteQuantite').value;
    const pourcentage = document.getElementById('ventePourcentage').value;

    fetch(`/dons/${donId}/vendre`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `quantite=${encodeURIComponent(quantite)}&pourcentage=${encodeURIComponent(pourcentage)}`
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            closeModal('venteDonModal');
            setTimeout(() => window.location.reload(), 1000);
        } else {
            showToast(data.message || 'Vente impossible', 'error');
        }
    })
    .catch(err => {
        console.error(err);
        showToast('Erreur lors de la vente', 'error');
    });
}

// =============================================
// RESET STANDARD (ADMIN)
// =============================================

function resetStandardData() {
    if (!confirm('Réinitialiser les données (dons & besoins) au standard ?\nLes données standard ne seront pas supprimées.')) {
        return;
    }

    fetch('/admin/reset-standard', {
        method: 'POST'
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            setTimeout(() => window.location.reload(), 1000);
        } else {
            showToast(data.message || 'Erreur', 'error');
        }
    })
    .catch(err => {
        console.error(err);
        showToast('Erreur lors de la réinitialisation', 'error');
    });
}

function updateDonOptions() {
    const besoinSelect = document.getElementById('attrBesoin');
    const donSelect = document.getElementById('attrDon');
    const selectedOption = besoinSelect.options[besoinSelect.selectedIndex];
    
    if (selectedOption && selectedOption.value) {
        const besoinType = selectedOption.dataset.type;
        
        Array.from(donSelect.options).forEach(option => {
            if (option.value === '') return;
            if (option.dataset.type === besoinType) {
                option.style.display = '';
            } else {
                option.style.display = 'none';
            }
        });
        donSelect.value = '';
        updateMaxQuantite();
    }
}

function updateMaxQuantite() {
    const donSelect = document.getElementById('attrDon');
    const quantiteInput = document.getElementById('attrQuantite');
    const hint = document.getElementById('quantiteHint');
    const selectedOption = donSelect.options[donSelect.selectedIndex];
    
    if (selectedOption && selectedOption.value) {
        const disponible = parseFloat(selectedOption.dataset.disponible);
        quantiteInput.max = disponible;
        hint.textContent = `Maximum disponible: ${disponible.toLocaleString()}`;
    } else {
        quantiteInput.max = '';
        hint.textContent = '';
    }
}

function saveAttribution(e) {
    e.preventDefault();
    
    const besoin_id = document.getElementById('attrBesoin').value;
    const don_id = document.getElementById('attrDon').value;
    const quantite = document.getElementById('attrQuantite').value;
    
    fetch('/attributions', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `besoin_id=${encodeURIComponent(besoin_id)}&don_id=${encodeURIComponent(don_id)}&quantite=${encodeURIComponent(quantite)}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            closeModal('attributionModal');
            setTimeout(() => window.location.reload(), 1000);
        } else {
            showToast(data.message, 'error');
        }
    })
    .catch(error => {
        showToast('Erreur lors de l\'attribution', 'error');
        console.error('Error:', error);
    });
}

function deleteAttribution(id) {
    if (!confirm('Êtes-vous sûr de vouloir supprimer cette attribution?')) {
        return;
    }
    
    fetch(`/attributions/${id}`, {
        method: 'DELETE'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            setTimeout(() => window.location.reload(), 1000);
        } else {
            showToast(data.message, 'error');
        }
    })
    .catch(error => {
        showToast('Erreur lors de la suppression', 'error');
        console.error('Error:', error);
    });
}

function filterAchats() {
    const regionId = document.getElementById('filterRegion') ? document.getElementById('filterRegion').value : '';
    const villeId = document.getElementById('filterVille') ? document.getElementById('filterVille').value : '';

    // Limiter les options de ville si région choisie
    if (document.getElementById('filterRegion') && document.getElementById('filterVille')) {
        filterVillesByRegion('filterRegion', 'filterVille', true);
    }

    const rows = document.querySelectorAll('#achatsTable tbody tr');
    rows.forEach(row => {
        const matchRegion = !regionId || row.dataset.region === regionId;
        const matchVille = !villeId || row.dataset.ville === villeId;
        row.style.display = (matchRegion && matchVille) ? '' : 'none';
    });
}

function deleteAchat(id) {
    if (!confirm('Êtes-vous sûr de vouloir supprimer cet achat?')) {
        return;
    }
    
    fetch(`/api/achats/${id}`, {
        method: 'DELETE'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            setTimeout(() => window.location.reload(), 1000);
        } else {
            showToast(data.message, 'error');
        }
    })
    .catch(error => {
        showToast('Erreur lors de la suppression', 'error');
        console.error('Error:', error);
    });
}

async function fetchAPI(url) {
    try {
        const response = await fetch(url);
        return await response.json();
    } catch (error) {
        console.error('API Error:', error);
        return null;
    }
}

document.addEventListener('DOMContentLoaded', function() {
    console.log('BNGRC App initialized');
    
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });
});


function updatePrixBesoin() {
    const typeSelect = document.getElementById('besoinType');
    const prixInput = document.getElementById('besoinPrixUnitaire');
    if (!typeSelect || !prixInput) return;

    const opt = typeSelect.options[typeSelect.selectedIndex];
    const categorie = opt ? opt.dataset.categorie : '';
    const prix = opt ? opt.dataset.prix : '';

    if (categorie === 'argent') {
        prixInput.value = '';
        prixInput.readOnly = true;
        prixInput.disabled = true;
        prixInput.placeholder = 'N/A (Argent)';
    } else {
        // Permet de modifier le prix unitaire pour les autres catégories
        prixInput.disabled = false;
        prixInput.readOnly = false;
        prixInput.value = prix ? Number(prix).toLocaleString() : '';
        prixInput.placeholder = 'Prix par défaut: ' + (prix ? Number(prix).toLocaleString() : 'Non défini');
    }
}

// Lier automatiquement au changement du type dans le modal Besoin
document.addEventListener('change', function(e) {
    if (e.target && e.target.id === 'besoinType') {
        updatePrixBesoin();
    }
});

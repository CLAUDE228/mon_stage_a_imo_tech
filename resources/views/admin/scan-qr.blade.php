@extends('layouts.app')

@section('title', 'Scan QR Code - Port Autonome de Lomé')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <div class="card-custom p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold mb-0">
                        <i class="fas fa-qrcode me-2"></i>Scanner QR Code - Entrée du port
                    </h2>
                    <a href="{{ route('admin.dashboard') }}" class="btn-custom btn-primary-custom">
                        <i class="fas fa-arrow-left me-2"></i>Retour au tableau de bord
                    </a>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Zone de scan -->
                <div class="row">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="fas fa-camera me-2"></i>Scanner le QR Code</h5>
                            </div>
                            <div class="card-body">
                                <div class="text-center mb-3">
                                    <p class="text-muted">Placez le QR code du bon de passage devant la caméra</p>
                                </div>
                                
                                <div id="reader" class="border rounded p-3 bg-light" style="min-height: 400px;">
                                    <!-- Le scanner sera initialisé ici -->
                                </div>
                                
                                <div class="mt-3 text-center">
                                    <button type="button" class="btn btn-primary" id="startScanBtn" onclick="startScan()">
                                        <i class="fas fa-play me-2"></i>Démarrer le scan
                                    </button>
                                    <button type="button" class="btn btn-secondary" id="stopScanBtn" onclick="stopScan()" style="display: none;">
                                        <i class="fas fa-stop me-2"></i>Arrêter le scan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informations du camion</h5>
                            </div>
                            <div class="card-body">
                                <div id="truckInfo" class="text-center">
                                    <p class="text-muted">Aucun camion scanné</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card mt-3">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="fas fa-history me-2"></i>Derniers scans</h5>
                            </div>
                            <div class="card-body">
                                <div id="scanHistory">
                                    <p class="text-muted text-center">Aucun scan récent</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistiques du parking -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Statistiques du parking</h5>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-md-3">
                                        <div class="stats-item">
                                            <h3 id="totalTrucks">0</h3>
                                            <p class="text-muted">Total camions</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="stats-item">
                                            <h3 id="inParking">0</h3>
                                            <p class="text-muted">Dans le parking</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="stats-item">
                                            <h3 id="arrivedToday">0</h3>
                                            <p class="text-muted">Arrivés aujourd'hui</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="stats-item">
                                            <h3 id="exitedToday">0</h3>
                                            <p class="text-muted">Sortis aujourd'hui</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de confirmation d'arrivée -->
<div class="modal fade" id="arrivalModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmation d'arrivée</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="arrivalInfo">
                    <!-- Les informations du camion seront affichées ici -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-success" onclick="confirmArrival()">
                    <i class="fas fa-check me-2"></i>Confirmer l'arrivée
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/html5-qrcode"></script>
<script>
let html5QrcodeScanner = null;
let currentScannedData = null;

document.addEventListener('DOMContentLoaded', function() {
    console.log('=== Script de scan QR chargé ===');
    
    // Charger les statistiques
    loadParkingStats();
    
    // Charger l'historique des scans
    loadScanHistory();
});

function startScan() {
    console.log('=== Démarrage du scan ===');
    
    const reader = document.getElementById('reader');
    const startBtn = document.getElementById('startScanBtn');
    const stopBtn = document.getElementById('stopScanBtn');
    
    // Masquer le bouton start et afficher stop
    startBtn.style.display = 'none';
    stopBtn.style.display = 'inline-block';
    
    // Initialiser le scanner
    html5QrcodeScanner = new Html5QrcodeScanner(
        "reader",
        { 
            fps: 10, 
            qrbox: { width: 250, height: 250 },
            aspectRatio: 1.0
        }
    );
    
    html5QrcodeScanner.render(onScanSuccess, onScanFailure);
}

function stopScan() {
    console.log('=== Arrêt du scan ===');
    
    if (html5QrcodeScanner) {
        html5QrcodeScanner.clear();
        html5QrcodeScanner = null;
    }
    
    const startBtn = document.getElementById('startScanBtn');
    const stopBtn = document.getElementById('stopScanBtn');
    
    startBtn.style.display = 'inline-block';
    stopBtn.style.display = 'none';
}

function onScanSuccess(decodedText, decodedResult) {
    console.log('=== QR Code scanné ===');
    console.log('Données:', decodedText);
    
    try {
        const qrData = JSON.parse(decodedText);
        currentScannedData = qrData;
        
        // Afficher les informations du camion
        displayTruckInfo(qrData);
        
        // Afficher le modal de confirmation
        showArrivalModal(qrData);
        
        // Arrêter le scan temporairement
        stopScan();
        
    } catch (error) {
        console.error('Erreur parsing QR:', error);
        alert('QR Code invalide. Veuillez scanner un bon de passage valide.');
    }
}

function onScanFailure(error) {
    // Erreur de scan - on continue
    console.log('Erreur de scan:', error);
}

function displayTruckInfo(qrData) {
    const truckInfo = document.getElementById('truckInfo');
    
    truckInfo.innerHTML = `
        <div class="text-center">
            <h6 class="text-primary">Camion identifié</h6>
            <p><strong>ID Demande:</strong> #${qrData.requestId}</p>
            <p><strong>Immatriculation:</strong> <code>${qrData.truckRegistration}</code></p>
            <p><strong>Chauffeur:</strong> ${qrData.driverName}</p>
            <p><strong>Type:</strong> ${qrData.type === 'chargement' ? 'Chargement' : 'Déchargement'}</p>
            <p><strong>Heure scan:</strong> ${new Date().toLocaleTimeString()}</p>
        </div>
    `;
}

function showArrivalModal(qrData) {
    const modal = document.getElementById('arrivalModal');
    const arrivalInfo = document.getElementById('arrivalInfo');
    
    arrivalInfo.innerHTML = `
        <div class="text-center">
            <h6 class="text-success mb-3">Confirmation d'arrivée</h6>
            <p><strong>ID Demande:</strong> #${qrData.requestId}</p>
            <p><strong>Immatriculation:</strong> <code>${qrData.truckRegistration}</code></p>
            <p><strong>Chauffeur:</strong> ${qrData.driverName}</p>
            <p><strong>Type d'opération:</strong> ${qrData.type === 'chargement' ? 'Chargement' : 'Déchargement'}</p>
            <p><strong>Heure d'arrivée:</strong> ${new Date().toLocaleString()}</p>
        </div>
    `;
    
    const bootstrapModal = new bootstrap.Modal(modal);
    bootstrapModal.show();
}

function confirmArrival() {
    if (!currentScannedData) {
        alert('Aucune donnée de scan disponible.');
        return;
    }
    
    console.log('=== Confirmation d\'arrivée ===');
    
    // Envoyer la confirmation au serveur
    fetch('{{ route("admin.confirm-arrival") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            requestId: currentScannedData.requestId,
            qrData: currentScannedData
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            console.log('✅ Arrivée confirmée');
            alert('Arrivée confirmée avec succès !');
            
            // Fermer le modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('arrivalModal'));
            modal.hide();
            
            // Réinitialiser les données
            currentScannedData = null;
            document.getElementById('truckInfo').innerHTML = '<p class="text-muted">Aucun camion scanné</p>';
            
            // Recharger les statistiques
            loadParkingStats();
            loadScanHistory();
            
            // Redémarrer le scan
            setTimeout(() => {
                startScan();
            }, 2000);
            
        } else {
            console.error('❌ Erreur:', data.message);
            alert('Erreur lors de la confirmation: ' + data.message);
        }
    })
    .catch(error => {
        console.error('❌ Erreur:', error);
        alert('Erreur lors de la confirmation d\'arrivée.');
    });
}

function loadParkingStats() {
    fetch('{{ route("admin.parking-stats") }}')
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('totalTrucks').textContent = data.data.total || 0;
            document.getElementById('inParking').textContent = data.data.in_parking || 0;
            document.getElementById('arrivedToday').textContent = data.data.arrived_today || 0;
            document.getElementById('exitedToday').textContent = data.data.exited_today || 0;
        }
    })
    .catch(error => {
        console.error('Erreur chargement stats:', error);
    });
}

function loadScanHistory() {
    fetch('{{ route("admin.scan-history") }}')
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const historyDiv = document.getElementById('scanHistory');
            if (data.scans.length > 0) {
                let html = '';
                data.scans.forEach(scan => {
                    html += `
                        <div class="border-bottom pb-2 mb-2">
                            <small class="text-muted">${scan.time}</small>
                            <p class="mb-1"><strong>${scan.truck}</strong></p>
                            <p class="mb-0 small">${scan.driver}</p>
                        </div>
                    `;
                });
                historyDiv.innerHTML = html;
            } else {
                historyDiv.innerHTML = '<p class="text-muted text-center">Aucun scan récent</p>';
            }
        }
    })
    .catch(error => {
        console.error('Erreur chargement historique:', error);
    });
}
</script>
@endsection 
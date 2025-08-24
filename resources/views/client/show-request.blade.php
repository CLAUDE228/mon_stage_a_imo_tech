@extends('layouts.app')

@section('title', 'Détails de la demande - Port Autonome de Lomé')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <div class="card-custom p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold mb-0">
                        <i class="fas fa-file-alt me-2"></i>Détails de la demande #{{ $request->id }}
                    </h2>
                    <a href="{{ route('client.dashboard') }}" class="btn-custom btn-primary-custom">
                        <i class="fas fa-arrow-left me-2"></i>Retour au tableau de bord
                    </a>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Informations de la demande -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informations générales</h5>
                            </div>
                            <div class="card-body">
                                <p><strong>ID Demande:</strong> #{{ $request->id }}</p>
                                <p><strong>Type:</strong> 
                                    @if($request->type === 'chargement')
                                        <span class="badge bg-primary">Chargement</span>
                                    @else
                                        <span class="badge bg-success">Déchargement</span>
                                    @endif
                                </p>
                                <p><strong>Statut:</strong> 
                                    @if($request->status === 'pending')
                                        <span class="badge bg-warning">En attente</span>
                                    @else
                                        <span class="badge bg-success">Validée</span>
                                    @endif
                                </p>
                                <p><strong>Date de soumission:</strong> {{ $request->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="fas fa-truck me-2"></i>Informations du camion</h5>
                            </div>
                            <div class="card-body">
                                <p><strong>Chauffeur:</strong> {{ $request->driver_name }}</p>
                                <p><strong>Immatriculation:</strong> <code>{{ $request->truck_registration }}</code></p>
                                <p><strong>Marchandise:</strong> {{ $request->cargo_type }}</p>
                                <p><strong>Poids/Volume:</strong> {{ $request->cargo_weight_volume ?? 'Non spécifié' }}</p>
                                <p><strong>Date d'opération:</strong> {{ $request->operation_date }}</p>
                                @if($request->observations)
                                    <p><strong>Observations:</strong> {{ $request->observations }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Documents joints -->
                @if($request->documents->count() > 0)
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="fas fa-paperclip me-2"></i>Documents joints ({{ $request->documents->count() }})</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    @foreach($request->documents as $document)
                                    <div class="col-md-4 mb-2">
                                        <div class="d-flex align-items-center p-2 border rounded">
                                            <i class="fas fa-file me-2 text-primary"></i>
                                            <span class="flex-grow-1">{{ $document->file_name }}</span>
                                            <a href="{{ Storage::url($document->file_path) }}" 
                                               class="btn btn-sm btn-outline-primary" 
                                               target="_blank">
                                                <i class="fas fa-download"></i>
                                            </a>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Signature électronique du client -->
                @if($request->status === 'validated')
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="fas fa-signature me-2"></i>Signature électronique du client</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="mb-3">
                                            <label class="form-label">Signature du chauffeur/client</label>
                                            <div class="border rounded p-3 bg-white" style="background: linear-gradient(45deg, #f8f9fa 25%, transparent 25%), linear-gradient(-45deg, #f8f9fa 25%, transparent 25%), linear-gradient(45deg, transparent 75%, #f8f9fa 75%), linear-gradient(-45deg, transparent 75%, #f8f9fa 75%); background-size: 20px 20px; background-position: 0 0, 0 10px, 10px -10px, -10px 0px;">
                                                <canvas id="clientSignatureCanvas" width="600" height="200" style="border: 2px solid #007bff; border-radius: 8px; cursor: crosshair; background: white; display: block; margin: 0 auto;"></canvas>
                                            </div>
                                            <div class="mt-2">
                                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="clearClientSignature()">
                                                    <i class="fas fa-eraser me-1"></i>Effacer
                                                </button>
                                                <span class="text-muted ms-2">Dessinez votre signature pour confirmer la réception du bon</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card bg-light">
                                            <div class="card-body">
                                                <h6 class="card-title">Signature actuelle</h6>
                                                <div id="clientSignaturePreview" class="text-center">
                                                    <p class="text-muted">Aucune signature</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Bouton de confirmation -->
                                <div class="text-center mt-3">
                                    <button type="button" class="btn btn-success" id="confirmSignatureBtn" onclick="confirmClientSignature()">
                                        <i class="fas fa-check me-2"></i>Confirmer la signature
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal de confirmation -->
<div class="modal fade" id="confirmationModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmation de signature</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir confirmer cette signature ?</p>
                <p class="text-muted small">Cette action enregistrera votre signature électronique pour cette demande.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-success" onclick="submitClientSignature()">
                    <i class="fas fa-check me-2"></i>Confirmer
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('=== Script de signature client chargé ===');
    
    // Variables pour la signature client
    const canvas = document.getElementById('clientSignatureCanvas');
    if (!canvas) {
        console.error('❌ Canvas signature client non trouvé');
        return;
    }
    
    const ctx = canvas.getContext('2d');
    let isDrawing = false;
    let lastX = 0;
    let lastY = 0;

    // Configuration du canvas
    ctx.strokeStyle = '#000';
    ctx.lineWidth = 3;
    ctx.lineCap = 'round';
    ctx.lineJoin = 'round';

    // Gestion de la signature
    canvas.addEventListener('mousedown', startDrawing);
    canvas.addEventListener('mousemove', draw);
    canvas.addEventListener('mouseup', stopDrawing);
    canvas.addEventListener('mouseout', stopDrawing);

    // Gestion tactile pour mobile
    canvas.addEventListener('touchstart', handleTouch);
    canvas.addEventListener('touchmove', handleTouch);
    canvas.addEventListener('touchend', stopDrawing);

    function startDrawing(e) {
        console.log('Début du dessin client');
        isDrawing = true;
        const pos = getPosition(e);
        lastX = pos.x;
        lastY = pos.y;
    }

    function draw(e) {
        if (!isDrawing) return;
        e.preventDefault();
        
        const pos = getPosition(e);
        ctx.beginPath();
        ctx.moveTo(lastX, lastY);
        ctx.lineTo(pos.x, pos.y);
        ctx.stroke();
        
        lastX = pos.x;
        lastY = pos.y;
        
        updateClientSignaturePreview();
    }

    function stopDrawing() {
        console.log('Fin du dessin client');
        isDrawing = false;
    }

    function getPosition(e) {
        const rect = canvas.getBoundingClientRect();
        const clientX = e.type.includes('touch') ? e.touches[0].clientX : e.clientX;
        const clientY = e.type.includes('touch') ? e.touches[0].clientY : e.clientY;
        
        return {
            x: (clientX - rect.left) * (canvas.width / rect.width),
            y: (clientY - rect.top) * (canvas.height / rect.height)
        };
    }

    function handleTouch(e) {
        e.preventDefault();
        if (e.type === 'touchstart') {
            startDrawing(e);
        } else if (e.type === 'touchmove') {
            draw(e);
        }
    }

    window.clearClientSignature = function() {
        console.log('Effacement de la signature client');
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        updateClientSignaturePreview();
    }

    function updateClientSignaturePreview() {
        const preview = document.getElementById('clientSignaturePreview');
        if (!preview) return;
        
        const imageData = canvas.toDataURL();
        
        // Vérifier si la signature n'est pas vide
        const emptyCanvas = document.createElement('canvas');
        emptyCanvas.width = canvas.width;
        emptyCanvas.height = canvas.height;
        const emptyData = emptyCanvas.toDataURL();
        
        if (imageData !== emptyData) {
            preview.innerHTML = `<img src="${imageData}" style="max-width: 100%; max-height: 100px; border: 1px solid #dee2e6; border-radius: 5px;" alt="Signature">`;
        } else {
            preview.innerHTML = '<p class="text-muted">Aucune signature</p>';
        }
    }

    window.confirmClientSignature = function() {
        console.log('=== Confirmation de signature client ===');
        
        // Vérifier que la signature n'est pas vide
        const imageData = canvas.toDataURL();
        const emptyCanvas = document.createElement('canvas');
        emptyCanvas.width = canvas.width;
        emptyCanvas.height = canvas.height;
        const emptyData = emptyCanvas.toDataURL();
        
        if (imageData === emptyData) {
            alert('Veuillez signer le document avant de confirmer.');
            return;
        }

        console.log('✅ Signature client validée');
        
        // Afficher le modal de confirmation
        const modalElement = document.getElementById('confirmationModal');
        if (modalElement && typeof bootstrap !== 'undefined') {
            try {
                const modal = new bootstrap.Modal(modalElement);
                modal.show();
            } catch (error) {
                console.error('Erreur modal:', error);
                // Si erreur modal, procéder directement
                submitClientSignature();
            }
        } else {
            // Si pas de modal, procéder directement
            submitClientSignature();
        }
    }

    window.submitClientSignature = function() {
        console.log('=== Soumission de la signature client ===');
        
        const imageData = canvas.toDataURL();
        
        // Envoyer la signature au serveur
        fetch('{{ route("client.submit-signature", $request->id) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                signature: imageData
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                console.log('✅ Signature enregistrée avec succès');
                alert('Signature enregistrée avec succès !');
                location.reload();
            } else {
                console.error('❌ Erreur:', data.message);
                alert('Erreur lors de l\'enregistrement de la signature: ' + data.message);
            }
        })
        .catch(error => {
            console.error('❌ Erreur:', error);
            alert('Erreur lors de l\'enregistrement de la signature.');
        });
        
        // Fermer le modal si possible
        const modalElement = document.getElementById('confirmationModal');
        if (modalElement && typeof bootstrap !== 'undefined') {
            try {
                const modal = bootstrap.Modal.getInstance(modalElement);
                if (modal) modal.hide();
            } catch (error) {
                console.error('Erreur fermeture modal:', error);
            }
        }
    }

    console.log('=== Script de signature client initialisé ===');
});
</script>
@endsection 
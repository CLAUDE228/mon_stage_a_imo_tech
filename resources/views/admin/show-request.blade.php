<!-- resources/views/admin/show-request.blade.php -->
@extends('layouts.app')

@section('title', 'Détail de la demande - Port Autonome de Lomé')

@section('content')
<div class="container mt-4">
<div class="row">
        <div class="col-12">
            <div class="card-custom p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold mb-0">
                        <i class="fas fa-file-alt me-2"></i>Demande #{{ $request->id }}
                    </h2>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.pending-requests') }}" class="btn-custom btn-primary-custom">
                            <i class="fas fa-arrow-left me-2"></i>Retour
                        </a>
                        @if($request->status === 'pending')
                            <form method="POST" action="{{ route('admin.validate-request', $request->id) }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn-custom btn-success-custom">
                                    <i class="fas fa-check me-2"></i>Valider
                                </button>
                            </form>
                        @endif
                        @if($request->status === 'validated')
                            <a href="{{ route('admin.generate-pdf', $request->id) }}" class="btn-custom btn-warning-custom">
                                <i class="fas fa-file-pdf me-2"></i>Générer PDF
                            </a>
                        @endif
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <h4 class="fw-bold mb-3">Informations du client</h4>
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Nom :</strong></td>
                                <td>{{ $request->user->name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Email :</strong></td>
                                <td>{{ $request->user->email }}</td>
                            </tr>
                            <tr>
                                <td><strong>Téléphone :</strong></td>
                                <td>{{ $request->user->phone_number }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h4 class="fw-bold mb-3">Informations de la demande</h4>
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Type :</strong></td>
                                <td>
                                    @if($request->type === 'chargement')
                                        <span class="badge bg-primary">Chargement</span>
                                    @else
                                        <span class="badge bg-success">Déchargement</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Statut :</strong></td>
                                <td>
                                    @if($request->status === 'pending')
                                        <span class="badge bg-warning">En attente</span>
                                    @else
                                        <span class="badge bg-success">Validée</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Date de soumission :</strong></td>
                                <td>{{ $request->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            @if($request->passage_number)
                            <tr>
                                <td><strong>Numéro de passage :</strong></td>
                                <td><strong>{{ $request->passage_number }}</strong></td>
                            </tr>
                            @endif
                        </table>
                    </div>
                </div>

                <hr class="my-4">

                <div class="row">
                    <div class="col-12">
                        <h4 class="fw-bold mb-3">Détails de l'opération</h4>
                <div class="row">
                    <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>Nom du chauffeur :</strong></td>
                                        <td>{{ $request->driver_name }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Immatriculation :</strong></td>
                                        <td>{{ $request->truck_registration }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Type de marchandise :</strong></td>
                                        <td>{{ $request->cargo_type }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Poids/Volume :</strong></td>
                                        <td>{{ $request->cargo_weight_volume }}</td>
                                    </tr>
                                </table>
                    </div>
                    <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>Date d'opération :</strong></td>
                                        <td>{{ $request->operation_date }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Heure d'opération :</strong></td>
                                        <td>{{ $request->operation_time }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Observations :</strong></td>
                                        <td>{{ $request->observations ?: 'Aucune' }}</td>
                                    </tr>
                                </table>
                    </div>
                </div>
            </div>
        </div>
        
                @if($request->documents->count() > 0)
                <hr class="my-4">
                <div class="row">
                    <div class="col-12">
                        <h4 class="fw-bold mb-3">
                            <i class="fas fa-file-alt me-2"></i>Documents joints
                        </h4>
                        
                        <!-- Onglets pour les documents -->
                        <ul class="nav nav-tabs" id="documentTabs" role="tablist">
                            @foreach($request->documents as $index => $document)
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ $index === 0 ? 'active' : '' }}" 
                                        id="tab-{{ $document->id }}" 
                                        data-bs-toggle="tab" 
                                        data-bs-target="#content-{{ $document->id }}" 
                                        type="button" 
                                        role="tab">
                                    <i class="fas fa-file-pdf text-danger me-1"></i>
                                    {{ $document->file_name }}
                                </button>
                            </li>
                            @endforeach
                        </ul>
                        
                        <!-- Contenu des onglets -->
                        <div class="tab-content mt-3" id="documentTabContent">
                            @foreach($request->documents as $index => $document)
                            <div class="tab-pane fade {{ $index === 0 ? 'show active' : '' }}" 
                                 id="content-{{ $document->id }}" 
                                 role="tabpanel">
                                
                                <div class="card">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h6 class="mb-0">
                                            <i class="fas fa-file-pdf text-danger me-2"></i>
                                            {{ $document->file_name }}
                                        </h6>
                                        <div class="btn-group">
                                            <a href="{{ asset('storage/' . $document->file_path) }}" 
                                               target="_blank" 
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-external-link-alt me-1"></i>Ouvrir dans un nouvel onglet
                                            </a>
                                            <a href="{{ asset('storage/' . $document->file_path) }}" 
                                               download="{{ $document->file_name }}"
                                               class="btn btn-sm btn-outline-success">
                                                <i class="fas fa-download me-1"></i>Télécharger
                                            </a>
                                        </div>
                                    </div>
                                    <div class="card-body p-0">
                                        <!-- Visualiseur PDF intégré -->
                                        <div class="pdf-viewer-container" style="height: 600px; overflow: hidden;">
                                            <iframe src="{{ asset('storage/' . $document->file_path) }}#toolbar=1&navpanes=1&scrollbar=1" 
                                                    style="width: 100%; height: 100%; border: none;"
                                                    title="{{ $document->file_name }}">
                                                <p>Votre navigateur ne supporte pas l'affichage des PDF. 
                                                   <a href="{{ asset('storage/' . $document->file_path) }}" target="_blank">Cliquez ici pour ouvrir le document</a>
                                                </p>
                                            </iframe>
                                        </div>
                                    </div>
                                    <div class="card-footer text-muted small">
                                        Document joint le {{ $document->created_at->format('d/m/Y à H:i') }}
                                    </div>
                                </div>
                            </div>
                            @endforeach
            </div>
                    </div>
                    </div>
                @else
                <hr class="my-4">
                <div class="row">
                    <div class="col-12">
                        <div class="alert alert-info">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-info-circle me-3 fa-2x"></i>
                                <div>
                                    <h6 class="mb-1">Aucun document joint</h6>
                                    <p class="mb-0">Cette demande ne contient aucun document joint pour le moment.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                @if($request->status === 'pending')
                <hr class="my-4">
                <div class="row">
                    <div class="col-12">
                        <h4 class="fw-bold mb-3">Actions</h4>
                        <form method="POST" action="{{ route('admin.validate-request', $request->id) }}">
                            @csrf
                            <button type="submit" class="btn-custom btn-success-custom">
                                <i class="fas fa-check me-2"></i>Valider la demande
                            </button>
                        </form>
                    </div>
                </div>
                @endif

                @if($request->status === 'validated')
                <hr class="my-4">
                <div class="row">
                    <div class="col-12">
                        <h4 class="fw-bold mb-3">Actions</h4>
                        <a href="{{ route('admin.generate-pdf', $request->id) }}" class="btn-custom btn-warning-custom">
                            <i class="fas fa-file-pdf me-2"></i>Générer le bon de passage
                        </a>
                    </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Amélioration des onglets de documents
    const tabButtons = document.querySelectorAll('[data-bs-toggle="tab"]');
    const tabPanes = document.querySelectorAll('.tab-pane');
    
    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Retirer la classe active de tous les onglets
            tabButtons.forEach(btn => btn.classList.remove('active'));
            tabPanes.forEach(pane => pane.classList.remove('show', 'active'));
            
            // Ajouter la classe active à l'onglet cliqué
            this.classList.add('active');
            const targetPane = document.querySelector(this.getAttribute('data-bs-target'));
            if (targetPane) {
                targetPane.classList.add('show', 'active');
            }
        });
    });
    
    // Amélioration du visualiseur PDF
    const pdfIframes = document.querySelectorAll('.pdf-viewer-container iframe');
    pdfIframes.forEach(iframe => {
        iframe.addEventListener('load', function() {
            console.log('PDF chargé:', this.src);
        });
        
        iframe.addEventListener('error', function() {
            console.error('Erreur de chargement PDF:', this.src);
            this.parentElement.innerHTML = `
                <div class="alert alert-warning m-3">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Impossible de charger le PDF. 
                    <a href="${this.src}" target="_blank" class="alert-link">Cliquez ici pour l'ouvrir dans un nouvel onglet</a>
                </div>
            `;
        });
    });
    
    // Animation de chargement pour les PDF
    const pdfContainers = document.querySelectorAll('.pdf-viewer-container');
    pdfContainers.forEach(container => {
        const iframe = container.querySelector('iframe');
        if (iframe) {
            container.innerHTML = `
                <div class="d-flex justify-content-center align-items-center" style="height: 600px;">
                    <div class="text-center">
                        <div class="spinner-border text-primary mb-3" role="status">
                            <span class="visually-hidden">Chargement...</span>
        </div>
                        <p class="text-muted">Chargement du document...</p>
    </div>
</div>
            ` + container.innerHTML;
        }
    });
    
    // Confirmation pour le bouton Valider
    const validateButtons = document.querySelectorAll('form[action*="validate"] button[type="submit"]');
    validateButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault(); // Empêcher la soumission immédiate
            
            if (!confirm('Êtes-vous sûr de vouloir valider cette demande ? Cette action ne peut pas être annulée.')) {
                return false;
            }
            
            // Afficher un indicateur de chargement
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Validation en cours...';
            this.disabled = true;
            
            // Soumettre le formulaire après un court délai
            setTimeout(() => {
                this.closest('form').submit();
            }, 500);
        });
    });
});
</script>
@endsection

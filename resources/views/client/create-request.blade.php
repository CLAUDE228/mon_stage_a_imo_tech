@extends('layouts.app')

@section('title', 'Nouvelle demande - Port Autonome de Lomé')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white text-center py-4">
                    <h2 class="mb-0">
                        <i class="fas fa-file-alt me-2"></i>
                        Nouvelle demande de {{ $type === 'chargement' ? 'chargement' : 'déchargement' }}
                    </h2>
                </div>
                
                <div class="card-body p-4">
                    <!-- Messages d'alerte -->
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            <strong>Succès !</strong> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Erreur !</strong> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Veuillez corriger les erreurs suivantes :</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Formulaire -->
                    <form method="POST" action="{{ route('client.store-request') }}" enctype="multipart/form-data" id="requestForm">
                        @csrf
                        <input type="hidden" name="type" value="{{ $type }}">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="driver_name" class="form-label fw-bold">
                                    <i class="fas fa-user me-2"></i>Nom du chauffeur *
                                </label>
                                <input type="text" 
                                       class="form-control @error('driver_name') is-invalid @enderror" 
                                       id="driver_name" 
                                       name="driver_name" 
                                       value="{{ old('driver_name') }}" 
                                       required 
                                       placeholder="Nom complet du chauffeur">
                                @error('driver_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="truck_registration" class="form-label fw-bold">
                                    <i class="fas fa-truck me-2"></i>Immatriculation du camion *
                                </label>
                                <input type="text" 
                                       class="form-control @error('truck_registration') is-invalid @enderror" 
                                       id="truck_registration" 
                                       name="truck_registration" 
                                       value="{{ old('truck_registration') }}" 
                                       required 
                                       placeholder="Ex: TG-1234-AB">
                                @error('truck_registration')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="cargo_type" class="form-label fw-bold">
                                    <i class="fas fa-box me-2"></i>Nature de la marchandise *
                                </label>
                                <input type="text" 
                                       class="form-control @error('cargo_type') is-invalid @enderror" 
                                       id="cargo_type" 
                                       name="cargo_type" 
                                       value="{{ old('cargo_type') }}" 
                                       required 
                                       placeholder="Ex: Conteneurs, Marchandises générales">
                                @error('cargo_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="cargo_weight_volume" class="form-label fw-bold">
                                    <i class="fas fa-weight-hanging me-2"></i>Poids ou volume
                                </label>
                                <input type="text" 
                                       class="form-control @error('cargo_weight_volume') is-invalid @enderror" 
                                       id="cargo_weight_volume" 
                                       name="cargo_weight_volume" 
                                       value="{{ old('cargo_weight_volume') }}" 
                                       placeholder="Ex: 20 tonnes, 40 m³">
                                @error('cargo_weight_volume')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="operation_date" class="form-label fw-bold">
                                    <i class="fas fa-calendar me-2"></i>Date de l'opération *
                                </label>
                                <input type="date" 
                                       class="form-control @error('operation_date') is-invalid @enderror" 
                                       id="operation_date" 
                                       name="operation_date" 
                                       value="{{ old('operation_date') }}" 
                                       required>
                                @error('operation_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="observations" class="form-label fw-bold">
                                    <i class="fas fa-comment me-2"></i>Observations
                                </label>
                                <textarea class="form-control @error('observations') is-invalid @enderror" 
                                          id="observations" 
                                          name="observations" 
                                          rows="3" 
                                          placeholder="Observations supplémentaires (optionnel)">{{ old('observations') }}</textarea>
                                @error('observations')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="documents" class="form-label fw-bold">
                                <i class="fas fa-file-pdf me-2"></i>Documents (PDF uniquement) *
                            </label>
                            <input type="file" 
                                   class="form-control @error('documents') is-invalid @enderror @error('documents.*') is-invalid @enderror" 
                                   id="documents" 
                                   name="documents[]" 
                                   multiple 
                                   accept=".pdf"
                                   required>
                            @error('documents')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @error('documents.*')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                <strong>Obligatoire :</strong> Au moins un document PDF est requis. Vous pouvez sélectionner plusieurs fichiers. Taille maximale: 2Mo par fichier.
                            </div>
                        </div>
                        
                        <!-- Note sur les frais -->
                        <div class="alert alert-info mb-4">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-info-circle me-3 fs-4"></i>
                                <div>
                                    <strong>Frais de traitement :</strong> 5 000 FCFA<br>
                                    <small class="text-muted">Les frais seront facturés lors de la prochaine étape (paiement)</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg" id="submitBtn">
                                <i class="fas fa-credit-card me-2"></i>
                                Continuer vers le paiement
                            </button>
                            <a href="{{ route('client.dashboard') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>
                                Retour au tableau de bord
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-dismiss des alertes après 8 secondes
    setTimeout(function() {
        var alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            var bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 8000);
    
    // Validation en temps réel pour la date
    const operationDate = document.getElementById('operation_date');
    if (operationDate) {
        const today = new Date().toISOString().split('T')[0];
        operationDate.setAttribute('min', today);
    }
    
    // Gestion de la soumission du formulaire
    const form = document.getElementById('requestForm');
    const submitBtn = document.getElementById('submitBtn');
    
    form.addEventListener('submit', function(e) {
        // Désactiver le bouton pour éviter les soumissions multiples
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Soumission en cours...';
        
        // Le formulaire sera soumis normalement
    });
    
    // Validation en temps réel
    const inputs = form.querySelectorAll('input[required]');
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value.trim() === '') {
                this.classList.add('is-invalid');
            } else {
                this.classList.remove('is-invalid');
            }
        });
    });
});
</script>
@endsection 
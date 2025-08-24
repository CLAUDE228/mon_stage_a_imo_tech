<!-- resources/views/client/create-unloading.blade.php -->
@extends('layouts.app')

@section('title', 'Demande de bon de déchargement - Port Autonome de Lomé')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8" data-aos="fade-right">
                <h1 class="hero-title">Demande de bon de déchargement</h1>
                <p class="hero-subtitle">Soumettez votre demande pour décharger vos marchandises d'un navire</p>
                <div class="d-flex gap-3 flex-wrap justify-content-center">
                    <a href="{{ route('client.dashboard') }}" class="btn-custom btn-warning-custom mb-2">
                        <i class="fas fa-arrow-left me-2"></i>Retour au tableau de bord
                    </a>
                </div>
            </div>
            <div class="col-lg-4" data-aos="fade-left">
                <img src="{{ asset('images/terminal-conteneurs.jpg') }}" 
                     alt="Terminal à conteneurs" class="img-fluid rounded-3 shadow-lg" 
                     style="max-height: 300px; width: 100%; object-fit: cover;">
            </div>
        </div>
    </div>
</section>

<!-- Form Section -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10 col-12">
                <div class="card-custom p-4" data-aos="fade-up">
                    <div class="text-center mb-4">
                        <i class="fas fa-download fa-3x text-success mb-3"></i>
                        <h2 class="fw-bold text-success">Formulaire de demande de déchargement</h2>
                        <p class="text-muted">Remplissez tous les champs requis pour soumettre votre demande</p>
                    </div>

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

                    <form method="POST" action="{{ route('client.store-request') }}" enctype="multipart/form-data" id="requestForm">
                    @csrf
                    <input type="hidden" name="type" value="dechargement">
                    
                        <div class="row">
                            <div class="col-lg-6 col-md-12 mb-3">
                                <label for="driver_name" class="form-label fw-bold">
                                    <i class="fas fa-user me-2"></i>Nom du chauffeur *
                                </label>
                                <input type="text" class="form-control @error('driver_name') is-invalid @enderror" 
                                       id="driver_name" name="driver_name" value="{{ old('driver_name') }}" required
                                       placeholder="Nom complet du chauffeur">
                        @error('driver_name')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                        @enderror
                    </div>
                    
                            <div class="col-lg-6 col-md-12 mb-3">
                                <label for="truck_registration" class="form-label fw-bold">
                                    <i class="fas fa-truck me-2"></i>Immatriculation du camion *
                                </label>
                                <input type="text" class="form-control @error('truck_registration') is-invalid @enderror" 
                                       id="truck_registration" name="truck_registration" value="{{ old('truck_registration') }}" required
                                       placeholder="Ex: TG-1234-AB">
                        @error('truck_registration')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                        @enderror
                            </div>
                    </div>
                    
                        <div class="row">
                            <div class="col-lg-6 col-md-12 mb-3">
                                <label for="cargo_type" class="form-label fw-bold">
                                    <i class="fas fa-box me-2"></i>Nature de la marchandise *
                                </label>
                                <input type="text" class="form-control @error('cargo_type') is-invalid @enderror" 
                                       id="cargo_type" name="cargo_type" value="{{ old('cargo_type') }}" required
                                       placeholder="Ex: Conteneurs, Marchandises générales, etc.">
                        @error('cargo_type')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                        @enderror
                    </div>
                    
                            <div class="col-lg-6 col-md-12 mb-3">
                                <label for="cargo_weight_volume" class="form-label fw-bold">
                                    <i class="fas fa-weight-hanging me-2"></i>Poids ou volume de la marchandise
                                </label>
                                <input type="text" class="form-control @error('cargo_weight_volume') is-invalid @enderror" 
                                       id="cargo_weight_volume" name="cargo_weight_volume" value="{{ old('cargo_weight_volume') }}"
                                       placeholder="Ex: 20 tonnes, 40 m³, 2 conteneurs">
                                @error('cargo_weight_volume')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-lg-6 col-md-12 mb-3">
                                <label for="operation_date" class="form-label fw-bold">
                                    <i class="fas fa-calendar me-2"></i>Date de l'opération *
                                </label>
                                <input type="date" class="form-control @error('operation_date') is-invalid @enderror" 
                                       id="operation_date" name="operation_date" value="{{ old('operation_date') }}" required>
                        @error('operation_date')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                        @enderror
                    </div>
                    
                            <div class="col-lg-6 col-md-12 mb-3">
                                <label for="observations" class="form-label fw-bold">
                                    <i class="fas fa-comment me-2"></i>Observations
                                </label>
                                <textarea class="form-control @error('observations') is-invalid @enderror" 
                                          id="observations" name="observations" rows="3" 
                                          placeholder="Observations supplémentaires (optionnel)">{{ old('observations') }}</textarea>
                                @error('observations')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="documents" class="form-label fw-bold">
                                <i class="fas fa-file-pdf me-2"></i>Documents (PDF uniquement) *
                            </label>
                            <input type="file" class="form-control @error('documents') is-invalid @enderror @error('documents.*') is-invalid @enderror" 
                                   id="documents" name="documents[]" multiple accept=".pdf" required>
                        @error('documents')
                                <div class="invalid-feedback">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                        @enderror
                        @error('documents.*')
                                <div class="invalid-feedback">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                        @enderror
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                <strong>Obligatoire :</strong> Au moins un document PDF est requis. Vous pouvez sélectionner plusieurs fichiers. Taille maximale: 2Mo par fichier.
                            </div>
                    </div>
                    
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn-custom btn-success-custom" id="submitBtn">
                                <i class="fas fa-paper-plane me-2"></i>Soumettre la demande
                            </button>
                            <a href="{{ route('client.dashboard') }}" class="btn-custom btn-secondary-custom">
                                <i class="fas fa-arrow-left me-2"></i>Retour au tableau de bord
                            </a>
                        </div>
                </form>
                </div>
            </div>
        </div>
    </div>
</section>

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
        submitBtn.innerHTML = '<div class="loading-spinner mx-auto"></div>';
        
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
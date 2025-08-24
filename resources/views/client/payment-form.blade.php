@extends('layouts.app')
@section('title', 'Paiement - Port Autonome de Lomé')
@section('content')

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-credit-card me-2"></i>Paiement de la demande</h4>
                </div>
                <div class="card-body">
                    
                    <!-- Résumé de la demande -->
                    <div class="alert alert-info mb-4">
                        <h6 class="fw-bold"><i class="fas fa-info-circle me-2"></i>Résumé de votre demande</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Type :</strong> {{ ucfirst($requestData['type']) }}<br>
                                <strong>Chauffeur :</strong> {{ $requestData['driver_name'] }}<br>
                                <strong>Camion :</strong> {{ $requestData['truck_registration'] }}
                            </div>
                            <div class="col-md-6">
                                <strong>Cargo :</strong> {{ $requestData['cargo_type'] }}<br>
                                <strong>Date :</strong> {{ \Carbon\Carbon::parse($requestData['operation_date'])->format('d/m/Y') }}<br>
                                @if(isset($requestData['observations']) && !empty($requestData['observations']))
                                    <strong>Observations :</strong> {{ $requestData['observations'] }}
                                @endif
                            </div>
                        </div>
                        
                        @if(session('pending_documents'))
                            <hr class="my-3">
                            <div class="row">
                                <div class="col-12">
                                    <strong><i class="fas fa-file-pdf me-2"></i>Documents joints :</strong>
                                    <ul class="list-unstyled mt-2 mb-0">
                                        @foreach(session('pending_documents') as $doc)
                                            <li><i class="fas fa-check-circle text-success me-2"></i>{{ $doc['original_name'] }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Formulaire de paiement -->
                    <form method="POST" action="{{ route('client.process-payment') }}" id="paymentForm">
                        @csrf
                        <input type="hidden" name="amount" value="5000">
                        
                        <!-- Méthodes de paiement -->
                        <div class="mb-4">
                            <h6 class="fw-bold mb-3"><i class="fas fa-mobile-alt me-2"></i>Choisissez votre méthode de paiement</h6>
                            
                            <!-- Yass -->
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="payment_method" id="yass" value="yass" required>
                                <label class="form-check-label d-flex align-items-center" for="yass">
                                    <div class="payment-method-icon bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="fas fa-mobile-alt"></i>
                                    </div>
                                    <div>
                                        <strong>Yass</strong><br>
                                        <small class="text-muted">Paiement mobile par Yass</small>
                                    </div>
                                </label>
                            </div>

                            <!-- Flooz -->
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="payment_method" id="flooz" value="flooz" required>
                                <label class="form-check-label d-flex align-items-center" for="flooz">
                                    <div class="payment-method-icon bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="fas fa-mobile-alt"></i>
                                    </div>
                                    <div>
                                        <strong>Flooz</strong><br>
                                        <small class="text-muted">Paiement mobile par Flooz</small>
                                    </div>
                                </label>
                            </div>

                            <!-- Carte bancaire -->
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="payment_method" id="card" value="card" required>
                                <label class="form-check-label d-flex align-items-center" for="card">
                                    <div class="payment-method-icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="fas fa-credit-card"></i>
                                    </div>
                                    <div>
                                        <strong>Carte bancaire</strong><br>
                                        <small class="text-muted">Visa, Mastercard, etc.</small>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Champs spécifiques Yass/Flooz -->
                        <div id="mobileFields" class="mb-4">
                            <div class="form-group">
                                <label for="phone_number" class="form-label fw-bold">
                                    <i class="fas fa-phone me-2"></i>Numéro de téléphone *
                                </label>
                                <div class="input-group">
                                    <select class="form-select" id="country_code" name="country_code" style="max-width:110px;" required>
                                        <option value="+228" selected>🇹🇬 +228</option>
                                        <option value="+229">🇧🇯 +229</option>
                                        <option value="+225">🇨🇮 +225</option>
                                        <option value="+226">🇧🇫 +226</option>
                                        <option value="+223">🇲🇱 +223</option>
                                        <option value="+221">🇸🇳 +221</option>
                                        <option value="+33">🇫🇷 +33</option>
                                        <option value="+234">🇳🇬 +234</option>
                                        <option value="+1">🇺🇸 +1</option>
                                        <!-- Ajoute d'autres pays si besoin -->
                                    </select>
                                    <input type="tel" 
                                           class="form-control @error('phone_number') is-invalid @enderror" 
                                           id="phone_number" 
                                           name="phone_number" 
                                           placeholder="Ex: 90123456" maxlength="15"
                                           required>
                                </div>
                                @error('phone_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Entrez votre numéro de téléphone (sans indicatif) puis choisissez le pays. Le numéro sera formaté automatiquement.
                                </div>
                                <div id="phone-error" class="text-danger small mt-1" style="display:none;"></div>
                            </div>
                        </div>

                        <!-- Champs spécifiques carte bancaire -->
                        <div id="cardFields" class="mb-4" style="display: none;">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label for="card_number" class="form-label fw-bold">
                                            <i class="fas fa-credit-card me-2"></i>Numéro de carte
                                        </label>
                                        <input type="text" class="form-control" id="card_number" name="card_number" 
                                               placeholder="1234 5678 9012 3456" maxlength="20">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="card_expiry" class="form-label fw-bold">Expiration</label>
                                        <input type="text" class="form-control" id="card_expiry" name="card_expiry" 
                                               placeholder="MM/YY" maxlength="5">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="card_cvv" class="form-label fw-bold">CVV</label>
                                        <input type="text" class="form-control" id="card_cvv" name="card_cvv" 
                                               placeholder="123" maxlength="4">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Montant et boutons -->
                        <div class="alert alert-success mb-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>Montant à payer :</strong>
                                    <span class="h4 text-success ms-2">5 000 FCFA</span>
                                </div>
                                <div class="text-end">
                                    <small class="text-muted">Frais de traitement inclus</small>
                                </div>
                            </div>
                        </div>

                        <!-- Boutons d'action -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('client.dashboard') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Retour
                            </a>
                            <button type="submit" class="btn btn-success btn-lg" id="payButton">
                                <i class="fas fa-credit-card me-2"></i>Effectuer le Paiement
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de confirmation -->
<div class="modal fade" id="paymentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-spinner fa-spin me-2"></i>Traitement en cours</h5>
            </div>
            <div class="modal-body text-center">
                <p>Veuillez patienter pendant le traitement de votre paiement...</p>
                <div class="progress">
                    <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%"></div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('=== Script de paiement ultra-simple chargé ===');
    
    const paymentForm = document.getElementById('paymentForm');
    const payButton = document.getElementById('payButton');
    const paymentModal = document.getElementById('paymentModal');
    const progressBar = document.querySelector('.progress-bar');

    console.log('Éléments trouvés:', {
        paymentForm: !!paymentForm,
        payButton: !!payButton,
        paymentModal: !!paymentModal,
        progressBar: !!progressBar
    });

    // Vérifier que Bootstrap est disponible
    if (typeof bootstrap === 'undefined') {
        console.error('❌ Bootstrap non trouvé !');
        alert('Erreur: Bootstrap non chargé. Veuillez recharger la page.');
        return;
    }

    const modal = new bootstrap.Modal(paymentModal);

    // Gérer l'affichage des champs selon la méthode de paiement
    const paymentMethods = document.querySelectorAll('input[name="payment_method"]');
    const cardFields = document.getElementById('cardFields');
    
    paymentMethods.forEach(method => {
        method.addEventListener('change', function() {
            console.log('Méthode de paiement sélectionnée:', this.value);
            
            if (cardFields) {
                cardFields.style.display = 'none';
                
                if (this.value === 'card') {
                    cardFields.style.display = 'block';
                }
            }
        });
    });

    // Gérer la soumission du formulaire - ULTRA SIMPLE
    if (paymentForm) {
        paymentForm.addEventListener('submit', function(e) {
            console.log('=== Tentative de soumission ultra-simple ===');
            
            // Empêcher la soumission automatique
            e.preventDefault();

            console.log('✅ Affichage du modal de progression...');

            // Afficher le modal de traitement
            modal.show();
            
            // Simuler la progression très rapide
            let progress = 0;
            const interval = setInterval(() => {
                progress += 25; // Très rapide
                if (progressBar) {
                    progressBar.style.width = progress + '%';
                }
                
                console.log('Progression:', progress + '%');
                
                if (progress >= 100) {
                    clearInterval(interval);
                    console.log('✅ Progression terminée, soumission immédiate...');
                    
                    // Désactiver le bouton
                    payButton.disabled = true;
                    payButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Traitement...';
                    
                    // Soumettre le formulaire immédiatement
                    console.log('Soumission vers:', paymentForm.action);
                    paymentForm.submit();
                }
            }, 50); // Très rapide
        });
    } else {
        console.error('❌ Formulaire de paiement non trouvé !');
    }

    // Test du bouton directement
    if (payButton) {
        payButton.addEventListener('click', function(e) {
            console.log('=== Bouton cliqué ===');
            console.log('Type d\'événement:', e.type);
            console.log('Bouton:', this);
        });
    }

    console.log('=== Script de paiement ultra-simple initialisé ===');
});

// Contrôle et uniformisation du numéro de téléphone
const phoneInput = document.getElementById('phone_number');
const countryCode = document.getElementById('country_code');
const phoneError = document.getElementById('phone-error');
const paymentForm = document.getElementById('paymentForm');

function isValidPhone(num) {
    // Simple contrôle : 8 à 12 chiffres, pas d'espaces, commence par un chiffre
    return /^\d{6,12}$/.test(num);
}

paymentForm.addEventListener('submit', function(e) {
    if (countryCode && phoneInput) {
        let raw = phoneInput.value.replace(/\s+/g, '');
        if (!isValidPhone(raw)) {
            phoneError.style.display = 'block';
            phoneError.textContent = 'Numéro invalide. Saisissez uniquement les chiffres, sans indicatif, 6 à 12 chiffres.';
            phoneInput.classList.add('is-invalid');
            e.preventDefault();
            return false;
        }
        phoneError.style.display = 'none';
        phoneInput.classList.remove('is-invalid');
        // On concatène l'indicatif et le numéro pour l'envoyer au backend
        phoneInput.value = countryCode.value + raw;
    }
});
</script>
@endpush 
<!-- resources/views/client/dashboard.blade.php -->
@extends('layouts.app')

@section('title', 'Tableau de bord Client - Port Autonome de Lomé')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8" data-aos="fade-right">
                <h1 class="hero-title">Tableau de bord Client</h1>
                <p class="hero-subtitle">Gérez vos demandes portuaires et suivez leur statut</p>
                <div class="d-flex gap-3 flex-wrap justify-content-center">
                    <a href="{{ route('client.create-loading') }}" class="btn-custom btn-primary-custom mb-2">
                        <i class="fas fa-upload me-2"></i>Nouvelle demande de chargement
                    </a>
                    <a href="{{ route('client.create-unloading') }}" class="btn-custom btn-success-custom mb-2">
                        <i class="fas fa-download me-2"></i>Nouvelle demande de déchargement
                    </a>
                </div>
            </div>
            <div class="col-lg-4" data-aos="fade-left">
                <img src="https://www.portdelome.tg/wp-content/uploads/2020/03/terminal-conteneurs.jpg" 
                     alt="Terminal à conteneurs" class="img-fluid rounded-3 shadow-lg" 
                     style="max-height: 300px; width: 100%; object-fit: cover;">
            </div>
        </div>
    </div>
</section>

<!-- Messages d'alerte -->
<section class="py-3">
    <div class="container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <strong>✅ Succès !</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>❌ Erreur !</strong> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>❌ Erreurs de validation :</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('warning'))
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <strong>Attention !</strong> {{ session('warning') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Messages de confirmation après paiement et soumission -->
        @if(session('payment_success') || session('request_submitted') || session('documents_attached') || session('processing_status') || session('notification_email') || session('new_request_ready'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-left: 5px solid #28a745;">
                <div class="d-flex align-items-start">
                    <i class="fas fa-check-circle me-3 fs-4 text-success"></i>
                    <div class="flex-grow-1">
                        <h6 class="fw-bold mb-3">🎉 Confirmation de paiement et soumission</h6>
                        <div class="row">
                            <div class="col-md-6">
                                @if(session('payment_success'))
                                    <div class="mb-2">
                                        <i class="fas fa-credit-card me-2 text-success"></i>
                                        <strong>{{ session('payment_success') }}</strong>
                                    </div>
                                @endif
                                @if(session('request_submitted'))
                                    <div class="mb-2">
                                        <i class="fas fa-file-alt me-2 text-success"></i>
                                        <strong>{{ session('request_submitted') }}</strong>
                                    </div>
                                @endif
                                @if(session('documents_attached'))
                                    <div class="mb-2">
                                        <i class="fas fa-paperclip me-2 text-success"></i>
                                        <strong>{{ session('documents_attached') }}</strong>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-6">
                                @if(session('processing_status'))
                                    <div class="mb-2">
                                        <i class="fas fa-clock me-2 text-warning"></i>
                                        <strong>{{ session('processing_status') }}</strong>
                                    </div>
                                @endif
                                @if(session('notification_email'))
                                    <div class="mb-2">
                                        <i class="fas fa-envelope me-2 text-info"></i>
                                        <strong>{{ session('notification_email') }}</strong>
                                    </div>
                                @endif
                                @if(session('new_request_ready'))
                                    <div class="mb-2">
                                        <i class="fas fa-plus-circle me-2 text-primary"></i>
                                        <strong>{{ session('new_request_ready') }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <hr class="my-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Votre demande a été enregistrée dans notre système
                            </small>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

<!-- Statistics Overview -->
<section class="py-5">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-12" data-aos="fade-up">
                <h2 class="text-white fw-bold mb-3">Vue d'ensemble</h2>
                <p class="text-white-50">Statistiques de vos demandes</p>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6 col-12" data-aos="zoom-in" data-aos-delay="100">
                <div class="stats-card">
                    <div class="stats-number">{{ Auth::user()->requests->count() }}</div>
                    <div class="stats-label">Total des demandes</div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 col-12" data-aos="zoom-in" data-aos-delay="200">
                <div class="stats-card">
                    <div class="stats-number">{{ Auth::user()->requests->where('status', 'pending')->count() }}</div>
                    <div class="stats-label">En attente</div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 col-12" data-aos="zoom-in" data-aos-delay="300">
                <div class="stats-card">
                    <div class="stats-number">{{ Auth::user()->requests->where('status', 'validated')->count() }}</div>
                    <div class="stats-label">Validées</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Recent Requests -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-12" data-aos="fade-up">
                <div class="card-custom p-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
                        <h3 class="fw-bold mb-3 mb-md-0">
                            <i class="fas fa-history me-2"></i>Mes demandes récentes
                        </h3>
                        <div class="d-flex gap-2">
                            <a href="{{ route('client.create-loading') }}" class="btn-custom btn-primary-custom">
                                <i class="fas fa-plus me-2"></i>Nouvelle demande
                            </a>
                        </div>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th><i class="fas fa-hashtag me-2"></i>ID</th>
                                    <th><i class="fas fa-ship me-2"></i>Type</th>
                                    <th><i class="fas fa-calendar me-2"></i>Date</th>
                                    <th><i class="fas fa-info-circle me-2"></i>Statut</th>
                                    <th><i class="fas fa-cogs me-2"></i>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse(Auth::user()->requests()->latest()->take(10)->get() as $request)
                                <tr>
                                    <td><strong>#{{ $request->id }}</strong></td>
                                    <td>
                                        @if($request->type === 'chargement')
                                            <span class="badge bg-primary">
                                                <i class="fas fa-upload me-1"></i>Chargement
                                            </span>
                                        @else
                                            <span class="badge bg-success">
                                                <i class="fas fa-download me-1"></i>Déchargement
                                            </span>
                                        @endif
                                    </td>
                                    <td>{{ $request->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        @if($request->status === 'pending')
                                            <span class="badge bg-warning">
                                                <i class="fas fa-clock me-1"></i>En attente
                                            </span>
                                        @else
                                            <span class="badge bg-success">
                                                <i class="fas fa-check me-1"></i>Validée
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('client.show-request', $request->id) }}" class="btn-custom btn-primary-custom btn-sm">
                                            <i class="fas fa-eye me-1"></i>Voir
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">
                                        <i class="fas fa-inbox fa-2x mb-2"></i>
                                        <p>Aucune demande pour le moment</p>
                                        <div class="d-flex justify-content-center">
                                            <a href="{{ route('client.create-loading') }}" class="btn-custom btn-primary-custom">
                                                <i class="fas fa-plus me-2"></i>Créer votre première demande
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quick Actions -->
<section class="py-5">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-12" data-aos="fade-up">
                <h2 class="text-white fw-bold mb-3">Actions rapides</h2>
                <p class="text-white-50">Accédez rapidement aux fonctionnalités principales</p>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-6 col-md-12" data-aos="fade-up" data-aos-delay="100">
                <div class="card-custom h-100 p-4 text-center">
                    <div class="mb-3">
                        <i class="fas fa-upload fa-3x text-primary"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Demande de Chargement</h4>
                    <p class="text-muted mb-4">Soumettez une demande pour charger vos marchandises à bord d'un navire.</p>
                    <a href="{{ route('client.create-loading') }}" class="btn-custom btn-primary-custom">
                        <i class="fas fa-plus me-2"></i>Nouvelle demande
                    </a>
                </div>
            </div>
            
            <div class="col-lg-6 col-md-12" data-aos="fade-up" data-aos-delay="200">
                <div class="card-custom h-100 p-4 text-center">
                    <div class="mb-3">
                        <i class="fas fa-download fa-3x text-success"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Demande de Déchargement</h4>
                    <p class="text-muted mb-4">Soumettez une demande pour décharger vos marchandises d'un navire.</p>
                    <a href="{{ route('client.create-unloading') }}" class="btn-custom btn-success-custom">
                        <i class="fas fa-plus me-2"></i>Nouvelle demande
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

<style>
/* Styles spécifiques pour le dashboard client responsive */
@media (max-width: 768px) {
    .hero-section .btn-custom {
        width: 100%;
        margin-bottom: 10px;
        text-align: center;
    }
    
    .hero-section .d-flex {
        flex-direction: column;
        align-items: center;
    }
    
    .hero-section .col-lg-4 {
        margin-top: 20px;
    }
    
    .card-custom .d-flex {
        flex-direction: column;
        align-items: stretch;
    }
    
    .card-custom .btn-custom {
        width: 100%;
        margin-bottom: 10px;
    }
    
    .table-responsive {
        font-size: 0.8rem;
    }
    
    .table th,
    .table td {
        padding: 0.5rem 0.25rem;
        vertical-align: middle;
    }
    
    .badge {
        font-size: 0.7rem;
        padding: 0.25rem 0.5rem;
    }
    
    .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
    }
}

@media (max-width: 576px) {
    .hero-title {
        font-size: 1.8rem;
        text-align: center;
    }
    
    .hero-subtitle {
        font-size: 0.9rem;
        text-align: center;
    }
    
    .hero-section .col-lg-8 {
        text-align: center;
    }
    
    .stats-card {
        margin-bottom: 15px;
    }
    
    .table-responsive {
        font-size: 0.75rem;
    }
    
    .table th,
    .table td {
        padding: 0.25rem 0.1rem;
    }
    
    .badge {
        font-size: 0.65rem;
        padding: 0.2rem 0.4rem;
    }
    
    .btn-sm {
        padding: 0.2rem 0.4rem;
        font-size: 0.7rem;
    }
    
    /* Masquer les colonnes moins importantes sur mobile */
    .table th:nth-child(3),
    .table td:nth-child(3) {
        display: none;
    }
    
    .card-custom h3 {
        font-size: 1.2rem;
    }
    
    .card-custom h4 {
        font-size: 1.1rem;
    }
}

@media (max-width: 375px) {
    .hero-title {
        font-size: 1.6rem;
    }
    
    .hero-subtitle {
        font-size: 0.8rem;
    }
    
    .stats-number {
        font-size: 1.4rem;
    }
    
    .stats-label {
        font-size: 0.8rem;
    }
    
    .table-responsive {
        font-size: 0.7rem;
    }
    
    .badge {
        font-size: 0.6rem;
    }
    
    .btn-sm {
        font-size: 0.65rem;
    }
}

/* Amélioration de l'espacement sur mobile */
@media (max-width: 768px) {
    .py-5 {
        padding-top: 2rem !important;
        padding-bottom: 2rem !important;
    }
    
    .mb-4 {
        margin-bottom: 1.5rem !important;
    }
    
    .mb-3 {
        margin-bottom: 1rem !important;
    }
}

/* Animation pour les cartes sur mobile */
@media (max-width: 768px) {
    .card-custom {
        transition: transform 0.3s ease;
    }
    
    .card-custom:hover {
        transform: translateY(-2px);
    }
    
    .stats-card {
        transition: transform 0.3s ease;
    }
    
    .stats-card:hover {
        transform: scale(1.02);
    }
}
</style>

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
    
    // Animation pour les statistiques
    const statsNumbers = document.querySelectorAll('.stats-number');
    statsNumbers.forEach(function(element) {
        const finalNumber = parseInt(element.textContent);
        let currentNumber = 0;
        const increment = finalNumber / 50;
        const timer = setInterval(function() {
            currentNumber += increment;
            if (currentNumber >= finalNumber) {
                element.textContent = finalNumber;
                clearInterval(timer);
            } else {
                element.textContent = Math.floor(currentNumber);
            }
        }, 50);
    });
});
</script>
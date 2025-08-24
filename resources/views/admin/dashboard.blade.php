<!-- resources/views/admin/dashboard.blade.php -->
@extends('layouts.app')

@section('title', 'Tableau de bord Admin - Port Autonome de Lomé')

@section('content')
<!-- Hero Section avec logo et nom du port -->
<section class="hero-section py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-2 col-4 text-center mb-3 mb-lg-0">
                <img src="{{ asset('images/logo-pal.png') }}" alt="Logo Port Autonome de Lomé" class="img-fluid" style="max-height: 90px;">
            </div>
            <div class="col-lg-10 col-8 text-lg-start text-center">
                <h1 class="fw-bold mb-1" style="font-size:2.1rem;">Port Autonome de Lomé</h1>
                <p class="lead mb-2">Plateforme numérique de gestion des demandes portuaires</p>
                <span class="badge bg-primary fs-6">Administrateur PAL</span>
            </div>
        </div>
    </div>
</section>

<!-- Tableau de bord -->
<section class="py-4">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h2 class="hero-title mb-2">Tableau de bord</h2>
                <p class="hero-subtitle">Gérez les demandes portuaires et supervisez les opérations</p>
            </div>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-lg-3 col-md-6 col-12" data-aos="zoom-in" data-aos-delay="100">
                <div class="stats-card">
                    <div class="stats-number">{{ \App\Models\PortRequest::count() }}</div>
                    <div class="stats-label">Demandes Totales</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12" data-aos="zoom-in" data-aos-delay="200">
                <div class="stats-card">
                    <div class="stats-number">{{ \App\Models\PortRequest::where('status', 'pending')->count() }}</div>
                    <div class="stats-label">En Attente</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12" data-aos="zoom-in" data-aos-delay="300">
                <div class="stats-card">
                    <div class="stats-number">{{ \App\Models\PortRequest::where('status', 'validated')->count() }}</div>
                    <div class="stats-label">Validées</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12" data-aos="zoom-in" data-aos-delay="400">
                <div class="stats-card">
                    <div class="stats-number">{{ \App\Models\User::where('role', 'client')->count() }}</div>
                    <div class="stats-label">Clients actifs</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services -->
<section class="py-4">
    <div class="container">
        <div class="row text-center mb-4">
            <div class="col-12">
                <h3 class="fw-bold mb-3">Nos Services</h3>
                <p class="text-muted mb-0">Découvrez nos solutions numériques pour la gestion portuaire</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card-custom h-100 p-4 text-center">
                    <img src="{{ asset('images/gestion-demandes.png') }}" alt="Gestion des Demandes" class="mb-3" style="max-height:60px;">
                    <h5 class="fw-bold mb-2">Gestion des Demandes</h5>
                    <p class="text-muted">Soumettez et suivez vos demandes de chargement et déchargement en temps réel.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-custom h-100 p-4 text-center">
                    <img src="{{ asset('images/suivi-temps-reel.png') }}" alt="Suivi en Temps Réel" class="mb-3" style="max-height:60px;">
                    <h5 class="fw-bold mb-2">Suivi en Temps Réel</h5>
                    <p class="text-muted">Suivez l'état de vos demandes et recevez des notifications instantanées.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-custom h-100 p-4 text-center">
                    <img src="{{ asset('images/documents-numeriques.png') }}" alt="Documents Numériques" class="mb-3" style="max-height:60px;">
                    <h5 class="fw-bold mb-2">Documents Numériques</h5>
                    <p class="text-muted">Générez et téléchargez vos documents officiels au format PDF.</p>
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
            <div class="col-lg-3 col-md-6 col-12" data-aos="fade-up" data-aos-delay="100">
                <div class="card-custom h-100 p-4 text-center">
                    <div class="mb-3">
                        <i class="fas fa-clock fa-3x text-warning"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Demandes en attente</h4>
                    <p class="text-muted mb-4">Examinez et traitez les nouvelles demandes soumises par les clients.</p>
                    <a href="{{ route('admin.pending-requests') }}" class="btn-custom btn-warning-custom">
                        <i class="fas fa-eye me-2"></i>Voir les demandes
                    </a>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 col-12" data-aos="fade-up" data-aos-delay="200">
                <div class="card-custom h-100 p-4 text-center">
                    <div class="mb-3">
                        <i class="fas fa-check-circle fa-3x text-success"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Demandes validées</h4>
                    <p class="text-muted mb-4">Consultez l'historique des demandes approuvées et générez les documents.</p>
                    <a href="{{ route('admin.validated-requests') }}" class="btn-custom btn-success-custom">
                        <i class="fas fa-list me-2"></i>Voir l'historique
                    </a>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 col-12" data-aos="fade-up" data-aos-delay="300">
                <div class="card-custom h-100 p-4 text-center">
                    <div class="mb-3">
                        <i class="fas fa-chart-line fa-3x text-primary"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Statistiques</h4>
                    <p class="text-muted mb-4">Analysez les tendances et performances avec des graphiques détaillés.</p>
                    <a href="{{ route('admin.statistics') }}" class="btn-custom btn-primary-custom">
                        <i class="fas fa-analytics me-2"></i>Voir les stats
                    </a>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 col-12" data-aos="fade-up" data-aos-delay="400">
                <div class="card-custom h-100 p-4 text-center">
                    <div class="mb-3">
                        <i class="fas fa-qrcode fa-3x text-info"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Scan QR Code</h4>
                    <p class="text-muted mb-4">Scanner les QR codes des camions à l'entrée du port pour confirmer les arrivées.</p>
                    <a href="{{ route('admin.scan-qr') }}" class="btn-custom btn-info-custom">
                        <i class="fas fa-camera me-2"></i>Scanner QR
                    </a>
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
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="fw-bold mb-0">
                            <i class="fas fa-history me-2"></i>Demandes récentes
                        </h3>
                        <a href="{{ route('admin.pending-requests') }}" class="btn-custom btn-primary-custom">
                            <i class="fas fa-arrow-right me-2"></i>Voir tout
                        </a>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th><i class="fas fa-hashtag me-2"></i>ID</th>
                                    <th><i class="fas fa-user me-2"></i>Client</th>
                                    <th><i class="fas fa-ship me-2"></i>Type</th>
                                    <th><i class="fas fa-calendar me-2"></i>Date</th>
                                    <th><i class="fas fa-info-circle me-2"></i>Statut</th>
                                    <th><i class="fas fa-cogs me-2"></i>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse(\App\Models\PortRequest::latest()->take(5)->get() as $request)
                                <tr>
                                    <td><strong>#{{ $request->id }}</strong></td>
                                    <td>{{ $request->user->name }}</td>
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
                                        <a href="{{ route('admin.show-request', $request->id) }}" 
                                           class="btn-custom btn-primary-custom btn-sm">
                                            <i class="fas fa-eye me-1"></i>Voir
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">
                                        <i class="fas fa-inbox fa-2x mb-2"></i>
                                        <p>Aucune demande pour le moment</p>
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



<!-- System Information -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6" data-aos="fade-right">
                <div class="card-custom p-4">
                    <h4 class="fw-bold mb-3">
                        <i class="fas fa-server me-2"></i>Informations système
                    </h4>
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="text-center p-3 bg-light rounded">
                                <i class="fas fa-users fa-2x text-primary mb-2"></i>
                                <h5 class="fw-bold">{{ \App\Models\User::count() }}</h5>
                                <small class="text-muted">Utilisateurs totaux</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center p-3 bg-light rounded">
                                <i class="fas fa-file-alt fa-2x text-success mb-2"></i>
                                <h5 class="fw-bold">{{ \App\Models\Document::count() }}</h5>
                                <small class="text-muted">Documents générés</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6" data-aos="fade-left">
                <div class="card-custom p-4">
                    <h4 class="fw-bold mb-3">
                        <i class="fas fa-chart-pie me-2"></i>Répartition des demandes
                    </h4>
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="text-center p-3 bg-light rounded">
                                <i class="fas fa-upload fa-2x text-primary mb-2"></i>
                                <h5 class="fw-bold">{{ \App\Models\PortRequest::where('type', 'chargement')->count() }}</h5>
                                <small class="text-muted">Chargements</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center p-3 bg-light rounded">
                                <i class="fas fa-download fa-2x text-success mb-2"></i>
                                <h5 class="fw-bold">{{ \App\Models\PortRequest::where('type', 'dechargement')->count() }}</h5>
                                <small class="text-muted">Déchargements</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quick Links -->
<section class="py-5">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-12" data-aos="fade-up">
                <h2 class="text-white fw-bold mb-3">Liens utiles</h2>
                <p class="text-white-50">Accès rapide aux ressources importantes</p>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                <a href="https://www.portdelome.tg" target="_blank" class="btn-custom btn-primary-custom w-100">
                    <i class="fas fa-external-link-alt me-2"></i>Site officiel PAL
                </a>
            </div>
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
                <a href="https://www.portdelome.tg/contact/" target="_blank" class="btn-custom btn-success-custom w-100">
                    <i class="fas fa-phone me-2"></i>Contact PAL
                </a>
            </div>
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="300">
                <a href="mailto:admin@portdelome.tg" class="btn-custom btn-warning-custom w-100">
                    <i class="fas fa-envelope me-2"></i>Support technique
                </a>
            </div>
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="400">
                <a href="#" class="btn-custom btn-danger-custom w-100">
                    <i class="fas fa-book me-2"></i>Guide utilisateur
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Code JavaScript pour les graphiques si nécessaire
    console.log('Dashboard admin chargé');
});
</script>
@endsection
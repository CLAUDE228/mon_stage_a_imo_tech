<!-- resources/views/welcome.blade.php -->
@extends('layouts.app')

@section('title', 'Accueil - Port Autonome de Lomé')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <h1 class="hero-title">Port Autonome de Lomé</h1>
                <p class="hero-subtitle">Plateforme numérique de gestion des demandes portuaires</p>
                <div class="d-flex gap-3 flex-wrap">
            @guest
                        <a href="{{ route('auth') }}" class="btn-custom btn-primary-custom" onclick="console.log('Auth clicked')">
                            <i class="fas fa-sign-in-alt me-2"></i>Se connecter / S'inscrire
                        </a>
            @else
                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="btn-custom btn-primary-custom">
                                <i class="fas fa-tachometer-alt me-2"></i>Tableau de bord Admin
                            </a>
                @else
                            <a href="{{ route('client.dashboard') }}" class="btn-custom btn-primary-custom">
                                <i class="fas fa-home me-2"></i>Mon espace client
                            </a>
                @endif
            @endguest
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <img src="https://www.portdelome.tg/wp-content/uploads/2020/03/port-lome-aerien.jpg" 
                     alt="Port de Lomé" class="img-fluid rounded-3 shadow-lg" 
                     style="max-height: 400px; width: 100%; object-fit: cover;">
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-12" data-aos="fade-up">
                <h2 class="text-white fw-bold mb-3">Nos Services</h2>
                <p class="text-white-50">Découvrez nos solutions numériques pour la gestion portuaire</p>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card-custom h-100 p-4 text-center">
                    <div class="mb-3">
                        <i class="fas fa-ship fa-3x text-primary"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Gestion des Demandes</h4>
                    <p class="text-muted">Soumettez et suivez vos demandes de chargement et déchargement en temps réel.</p>
                </div>
            </div>
            
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card-custom h-100 p-4 text-center">
                    <div class="mb-3">
                        <i class="fas fa-chart-line fa-3x text-success"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Suivi en Temps Réel</h4>
                    <p class="text-muted">Suivez l'état de vos demandes et recevez des notifications instantanées.</p>
                </div>
            </div>
            
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="card-custom h-100 p-4 text-center">
                    <div class="mb-3">
                        <i class="fas fa-file-pdf fa-3x text-warning"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Documents Numériques</h4>
                    <p class="text-muted">Générez et téléchargez vos documents officiels au format PDF.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3 col-md-6 col-12" data-aos="zoom-in" data-aos-delay="100">
                <div class="stats-card">
                    <div class="stats-number">{{ \App\Models\PortRequest::count() }}</div>
                    <div class="stats-label">Demandes Totales</div>
                </div>
            </div>
            
                        <div class="col-lg-3 col-md-6 col-12" data-aos="zoom-in" data-aos-delay="200">
                <div class="stats-card">
                    <div class="stats-number">{{ \App\Models\PortRequest::where('status', 'en_attente')->count() }}</div>
                    <div class="stats-label">En Attente</div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 col-12" data-aos="zoom-in" data-aos-delay="300">
                <div class="stats-card">
                    <div class="stats-number">{{ \App\Models\PortRequest::where('status', 'valide')->count() }}</div>
                    <div class="stats-label">Validées</div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-12" data-aos="zoom-in" data-aos-delay="400">
                <div class="stats-card">
                    <div class="stats-number">{{ \App\Models\User::count() }}</div>
                    <div class="stats-label">Utilisateurs</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <img src="https://www.portdelome.tg/wp-content/uploads/2020/03/terminal-conteneurs.jpg" 
                     alt="Terminal à conteneurs" class="img-fluid rounded-3 shadow-lg" 
                     style="max-height: 400px; width: 100%; object-fit: cover;">
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <h2 class="text-white fw-bold mb-4">À propos du Port Autonome de Lomé</h2>
                <p class="text-white-50 mb-4">
                    Le Port Autonome de Lomé est le principal port de commerce du Togo et l'un des plus importants 
                    de la sous-région ouest-africaine. Notre plateforme numérique facilite la gestion des demandes 
                    portuaires pour une expérience plus fluide et efficace.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="https://www.portdelome.tg" target="_blank" class="btn-custom btn-primary-custom">
                        <i class="fas fa-external-link-alt me-2"></i>Site officiel
                    </a>
                    <a href="https://www.portdelome.tg/contact/" target="_blank" class="btn-custom btn-success-custom">
                        <i class="fas fa-phone me-2"></i>Nous contacter
                    </a>
                </div>

                <!-- Boutons de test pour vérifier les routes -->
                <div class="mt-3">
                    <h6 class="text-white mb-2">Test des routes :</h6>
                    <div class="d-flex gap-2 flex-wrap justify-content-center">
                        <a href="{{ route('test.system') }}" class="btn btn-warning btn-sm mb-2">
                            <i class="fas fa-cogs me-1"></i>Test Système Complet
                        </a>
                        <a href="{{ route('auth') }}" class="btn btn-primary btn-sm mb-2">
                            <i class="fas fa-sign-in-alt me-1"></i>Connexion/Inscription
                        </a>
                        <a href="/test-client-connection" class="btn btn-success btn-sm mb-2">
                            <i class="fas fa-user me-1"></i>Test Client
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Details -->
<section class="py-5">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-12" data-aos="fade-up">
                <h2 class="text-white fw-bold mb-3">Types de Demandes</h2>
                <p class="text-white-50">Choisissez le type de demande qui correspond à vos besoins</p>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                <div class="card-custom p-4">
                    <div class="row align-items-center">
                        <div class="col-lg-4 col-md-12 text-center mb-3">
                            <i class="fas fa-upload fa-4x text-primary mb-3"></i>
                        </div>
                        <div class="col-lg-8 col-md-12">
                            <h4 class="fw-bold mb-3">Demande de Chargement</h4>
                            <p class="text-muted mb-3">
                                Soumettez une demande pour charger vos marchandises à bord d'un navire.
                            </p>
                            @auth
                                @if(Auth::user()->role === 'client')
                                    <a href="{{ route('client.create-loading') }}" class="btn-custom btn-primary-custom">
                                        <i class="fas fa-plus me-2"></i>Nouvelle demande
                                    </a>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                <div class="card-custom p-4">
                    <div class="row align-items-center">
                        <div class="col-lg-4 col-md-12 text-center mb-3">
                            <i class="fas fa-download fa-4x text-success mb-3"></i>
                        </div>
                        <div class="col-lg-8 col-md-12">
                            <h4 class="fw-bold mb-3">Demande de Déchargement</h4>
                            <p class="text-muted mb-3">
                                Soumettez une demande pour décharger vos marchandises d'un navire.
                            </p>
                            @auth
                                @if(Auth::user()->role === 'client')
                                    <a href="{{ route('client.create-unloading') }}" class="btn-custom btn-success-custom">
                                        <i class="fas fa-plus me-2"></i>Nouvelle demande
                                    </a>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center" data-aos="fade-up">
                <h2 class="text-white fw-bold mb-4">Besoin d'aide ?</h2>
                <p class="text-white-50 mb-4">
                    Notre équipe est là pour vous accompagner dans l'utilisation de notre plateforme.
                </p>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <a href="mailto:contact@portdelome.tg" class="btn-custom btn-primary-custom">
                        <i class="fas fa-envelope me-2"></i>Nous écrire
                    </a>
                    <a href="tel:+22822210000" class="btn-custom btn-success-custom">
                        <i class="fas fa-phone me-2"></i>Nous appeler
                    </a>
                    <a href="https://www.portdelome.tg/contact/" target="_blank" class="btn-custom btn-warning-custom">
                        <i class="fas fa-map-marker-alt me-2"></i>Nous rendre visite
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer CTA -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center" data-aos="fade-up">
                <div class="card-custom p-5">
                    <h3 class="fw-bold mb-3">Prêt à commencer ?</h3>
                    <p class="text-muted mb-4">
                        Rejoignez notre plateforme numérique et simplifiez vos démarches portuaires.
                    </p>
                    @guest
                        <div class="d-flex gap-3 justify-content-center flex-wrap">
                            <a href="{{ route('auth') }}" class="btn-custom btn-primary-custom" id="registerBtn">
                                <i class="fas fa-user-plus me-2"></i>Créer un compte
                            </a>
                            <a href="{{ route('auth') }}" class="btn-custom btn-success-custom" id="loginBtn">
                                <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                            </a>
                        </div>
                    @else
                        <div class="d-flex gap-3 justify-content-center flex-wrap">
                            @if(Auth::user()->role === 'admin')
                                <a href="{{ route('admin.dashboard') }}" class="btn-custom btn-primary-custom">
                                    <i class="fas fa-tachometer-alt me-2"></i>Accéder au tableau de bord
                                </a>
                            @else
                                <a href="{{ route('client.dashboard') }}" class="btn-custom btn-primary-custom">
                                    <i class="fas fa-home me-2"></i>Accéder à mon espace
                                </a>
                            @endif
                        </div>
                    @endguest
            </div>
        </div>
    </div>
</div>
</section>
@endsection
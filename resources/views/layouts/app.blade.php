<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Port Autonome de Lomé - Gestion des Demandes')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    @yield('head')
    
    <style>
        :root {
            --primary-blue: #1e3a8a;
            --secondary-blue: #3b82f6;
            --accent-blue: #60a5fa;
            --light-blue: #dbeafe;
            --dark-blue: #1e40af;
            --ocean-blue: #0ea5e9;
            --wave-blue: #0284c7;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            /* background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 50%, var(--accent-blue) 100%); */
            background: none !important;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        /* Animated Background */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 80%, rgba(30, 58, 138, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(59, 130, 246, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(96, 165, 250, 0.2) 0%, transparent 50%);
            z-index: -1;
            animation: backgroundShift 20s ease-in-out infinite;
        }

        @keyframes backgroundShift {
            0%, 100% { transform: scale(1) rotate(0deg); }
            50% { transform: scale(1.1) rotate(1deg); }
        }

        /* Floating Elements */
        .floating-element {
            position: absolute;
            opacity: 0.1;
            animation: float 6s ease-in-out infinite;
        }

        .floating-element:nth-child(1) {
            top: 10%;
            left: 10%;
            animation-delay: 0s;
        }

        .floating-element:nth-child(2) {
            top: 20%;
            right: 15%;
            animation-delay: 2s;
        }

        .floating-element:nth-child(3) {
            bottom: 15%;
            left: 20%;
            animation-delay: 4s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }

        /* Navigation */
        .navbar {
            background: rgba(30, 58, 138, 0.95) !important;
            backdrop-filter: blur(10px);
            border-bottom: 2px solid var(--accent-blue);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            min-height: 60px;
            padding: 0.5rem 0;
        }

        .navbar-brand {
            font-weight: 700;
            color: white !important;
            font-size: 1.3rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .navbar-brand img {
            height: 35px;
            margin-right: 8px;
            filter: drop-shadow(2px 2px 4px rgba(0, 0, 0, 0.3));
        }

        .navbar-nav .nav-link {
            color: white !important;
            font-weight: 500;
            margin: 0 8px;
            padding: 6px 12px !important;
            border-radius: 20px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            font-size: 0.9rem;
        }

        .navbar-nav .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .navbar-nav .nav-link:hover::before {
            left: 100%;
        }

        .navbar-nav .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        /* Buttons */
        .btn-custom {
            background: linear-gradient(135deg, var(--secondary-blue), var(--accent-blue));
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            position: relative;
            overflow: hidden;
        }

        .btn-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }

        .btn-custom:hover::before {
            left: 100%;
        }

        .btn-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
            color: white;
            text-decoration: none;
        }

        .btn-custom:active {
            transform: translateY(-1px);
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
        }

        .btn-success-custom {
            background: linear-gradient(135deg, #059669, #10b981);
        }

        .btn-warning-custom {
            background: linear-gradient(135deg, #d97706, #f59e0b);
        }

        .btn-danger-custom {
            background: linear-gradient(135deg, #dc2626, #ef4444);
        }

        /* Cards */
        .card-custom {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: none;
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .card-custom:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
        }

        .card-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-blue), var(--secondary-blue), var(--accent-blue));
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, rgba(30, 58, 138, 0.9), rgba(59, 130, 246, 0.8));
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('https://images.unsplash.com/photo-1569263979104-865ab566b7c9?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80') center/cover;
            opacity: 0.3;
            z-index: -1;
        }

        .hero-title {
            font-size: 3rem;
            font-weight: 700;
            color: white;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            margin-bottom: 1rem;
        }

        .hero-subtitle {
            font-size: 1.2rem;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 2rem;
        }

        /* Stats Cards */
        .stats-card {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            color: white;
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .stats-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            animation: rotate 10s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .stats-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .stats-label {
            font-size: 1rem;
            opacity: 0.9;
        }

        /* Loading Animation */
        .loading-spinner {
            width: 40px;
            height: 40px;
            border: 4px solid rgba(255, 255, 255, 0.3);
            border-top: 4px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Footer */
        .footer {
            background: rgba(30, 58, 138, 0.95);
            color: white;
            padding: 2rem 0;
            margin-top: auto;
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .hero-title { font-size: 2.8rem; }
            .stats-number { font-size: 2.2rem; }
        }

        @media (max-width: 992px) {
            .hero-title { font-size: 2.5rem; }
            .navbar-brand { font-size: 1.2rem; }
            .navbar-brand img { height: 32px; }
            .btn-custom { padding: 10px 25px; font-size: 0.9rem; }
            .stats-card { padding: 1.5rem; }
            .stats-number { font-size: 2rem; }
        }

        @media (max-width: 768px) {
            .hero-title { font-size: 2.2rem; }
            .hero-subtitle { font-size: 1rem; }
            .navbar-brand { font-size: 1.1rem; }
            .navbar-brand img { height: 30px; }
            .navbar-nav .nav-link { font-size: 0.85rem; padding: 8px 12px !important; margin: 2px 0; }
            .btn-custom { padding: 12px 20px; font-size: 0.85rem; width: 100%; margin-bottom: 10px; }
            .card-custom { margin-bottom: 20px; }
            .stats-card { padding: 1.5rem; margin-bottom: 15px; }
            .stats-number { font-size: 1.8rem; }
            .stats-label { font-size: 0.9rem; }
            .floating-element { display: none; }
            .hero-section { padding: 60px 0; }
            .footer { text-align: center; }
            .footer .col-md-6.text-end { text-align: center !important; margin-top: 15px; }
        }

        @media (max-width: 576px) {
            .hero-title { font-size: 1.8rem; }
            .hero-subtitle { font-size: 0.9rem; }
            .navbar-brand { font-size: 1rem; }
            .navbar-brand img { height: 25px; }
            .navbar-nav .nav-link { font-size: 0.8rem; padding: 10px 15px !important; text-align: center; }
            .btn-custom { padding: 15px 20px; font-size: 0.9rem; border-radius: 20px; }
            .card-custom { padding: 1.5rem !important; border-radius: 15px; }
            .stats-card { padding: 1.2rem; }
            .stats-number { font-size: 1.6rem; }
            .stats-label { font-size: 0.8rem; }
            .hero-section { padding: 50px 0; }
            .container { padding-left: 15px; padding-right: 15px; }
            .row { margin-left: -10px; margin-right: -10px; }
            .col, .col-1, .col-2, .col-3, .col-4, .col-5, .col-6, .col-7, .col-8, .col-9, .col-10, .col-11, .col-12, .col-sm, .col-sm-1, .col-sm-2, .col-sm-3, .col-sm-4, .col-sm-5, .col-sm-6, .col-sm-7, .col-sm-8, .col-sm-9, .col-sm-10, .col-sm-11, .col-sm-12, .col-md, .col-md-1, .col-md-2, .col-md-3, .col-md-4, .col-md-5, .col-md-6, .col-md-7, .col-md-8, .col-md-9, .col-md-10, .col-md-11, .col-md-12, .col-lg, .col-lg-1, .col-lg-2, .col-lg-3, .col-lg-4, .col-lg-5, .col-lg-6, .col-lg-7, .col-lg-8, .col-lg-9, .col-lg-10, .col-lg-11, .col-lg-12, .col-xl, .col-xl-1, .col-xl-2, .col-xl-3, .col-xl-4, .col-xl-5, .col-xl-6, .col-xl-7, .col-xl-8, .col-xl-9, .col-xl-10, .col-xl-11, .col-xl-12 { padding-left: 10px; padding-right: 10px; }
        }

        @media (max-width: 375px) {
            .hero-title { font-size: 1.6rem; }
            .navbar-brand { font-size: 0.9rem; }
            .navbar-brand img { height: 22px; }
            .btn-custom { padding: 12px 18px; font-size: 0.8rem; }
            .card-custom { padding: 1.2rem !important; }
            .stats-card { padding: 1rem; }
            .stats-number { font-size: 1.4rem; }
        }

        /* Responsive Tables */
        @media (max-width: 768px) {
            .table-responsive { font-size: 0.85rem; }
            .table th, .table td { padding: 0.5rem 0.25rem; }
            .table .btn-sm { padding: 0.25rem 0.5rem; font-size: 0.75rem; }
            .badge { font-size: 0.7rem; }
        }

        @media (max-width: 576px) {
            .table-responsive { font-size: 0.8rem; }
            .table th, .table td { padding: 0.25rem 0.1rem; }
            .table .btn-sm { padding: 0.2rem 0.4rem; font-size: 0.7rem; }
            .badge { font-size: 0.65rem; }
            /* Hide less important columns on mobile */
            .table th:nth-child(3), .table td:nth-child(3) { display: none; }
        }

        /* Responsive Images */
        @media (max-width: 768px) {
            .img-fluid { max-height: 250px !important; }
        }

        @media (max-width: 576px) {
            .img-fluid { max-height: 200px !important; }
        }

        /* Responsive Navigation */
        @media (max-width: 768px) {
            .navbar-nav .dropdown-menu {
                background: rgba(30, 58, 138, 0.95);
                border: 1px solid var(--accent-blue);
            }
            
            .navbar-nav .dropdown-item {
                color: white !important;
            }
            
            .navbar-nav .dropdown-item:hover {
                background: rgba(255, 255, 255, 0.1);
            }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--light-blue);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--secondary-blue);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-blue);
        }

        /* PDF Viewer Styles */
        .pdf-viewer-container {
            background: #f8f9fa;
            border-radius: 8px;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .pdf-viewer-container iframe {
            border-radius: 8px;
        }

        /* Document Tabs */
        .nav-tabs .nav-link {
            border: none;
            border-bottom: 3px solid transparent;
            color: var(--primary-blue);
            font-weight: 500;
            padding: 12px 20px;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            margin-right: 5px;
            border-radius: 8px 8px 0 0;
        }

        .nav-tabs .nav-link:hover {
            background: rgba(255, 255, 255, 0.2);
            border-bottom-color: var(--accent-blue);
            transform: translateY(-2px);
        }

        .nav-tabs .nav-link.active {
            background: white;
            border-bottom-color: var(--primary-blue);
            color: var(--primary-blue);
            font-weight: 600;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
        }

        .tab-content {
            background: white;
            border-radius: 0 8px 8px 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .tab-pane {
            padding: 0;
        }

        /* Document Card */
        .card-header {
            background: linear-gradient(135deg, var(--light-blue), white);
            border-bottom: 2px solid var(--accent-blue);
        }

        .btn-group .btn {
            border-radius: 20px;
            margin: 0 2px;
            font-size: 0.85rem;
            padding: 6px 12px;
        }

        .card-footer {
            background: var(--light-blue);
            border-top: 1px solid var(--accent-blue);
        }
    </style>
</head>
<body style="background: none;">
    <!-- Diaporama d'images en fond -->
    <div id="background-carousel" class="carousel slide carousel-fade position-fixed w-100 h-100" data-bs-ride="carousel" style="z-index: -2; top:0; left:0;">
        <div class="carousel-inner w-100 h-100">
            <div class="carousel-item active w-100 h-100">
                <img src="{{ asset('images/slide1.jpg') }}" class="d-block w-100 h-100 object-fit-cover" style="object-fit:cover; min-height:100vh;" alt="Slide 1">
            </div>
            <div class="carousel-item w-100 h-100">
                <img src="{{ asset('images/slide2.jpg') }}" class="d-block w-100 h-100 object-fit-cover" style="object-fit:cover; min-height:100vh;" alt="Slide 2">
            </div>
            <div class="carousel-item w-100 h-100">
                <img src="{{ asset('images/slide3.jpg') }}" class="d-block w-100 h-100 object-fit-cover" style="object-fit:cover; min-height:100vh;" alt="Slide 3">
            </div>
        </div>
    </div>
    <!-- Overlay sombre pour lisibilité -->
    <div style="position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(30,58,138,0.45);z-index:-1;"></div>
    <!-- Floating Elements -->
    <div class="floating-element">
        <i class="fas fa-ship fa-3x" style="color: rgba(255, 255, 255, 0.1);"></i>
    </div>
    <div class="floating-element">
        <i class="fas fa-anchor fa-2x" style="color: rgba(255, 255, 255, 0.1);"></i>
    </div>
    <div class="floating-element">
        <i class="fas fa-water fa-3x" style="color: rgba(255, 255, 255, 0.1);"></i>
    </div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ url('/') }}">
                <img src="{{ asset('images/logo-pal.png') }}" alt="Logo Port Autonome de Lomé">
                <span class="d-none d-sm-inline">Port Autonome de Lomé</span>
                <span class="d-inline d-sm-none">PAL</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    @guest
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('auth') }}">
                                <i class="fas fa-sign-in-alt me-2"></i>Connexion
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('auth') }}">
                                <i class="fas fa-user-plus me-2"></i>Inscription
                            </a>
                        </li>
                    @else
                        @if(Auth::user()->role === 'admin')
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                    <i class="fas fa-tachometer-alt me-2"></i>Tableau de bord
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.pending-requests') }}">
                                    <i class="fas fa-clock me-2"></i>Demandes en attente
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.validated-requests') }}">
                                    <i class="fas fa-check-circle me-2"></i>Demandes validées
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.statistics') }}">
                                    <i class="fas fa-chart-bar me-2"></i>Statistiques
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.map') }}">
                                    <i class="fas fa-map-marked-alt me-2"></i>Carte
                                </a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('client.dashboard') }}">
                                    <i class="fas fa-home me-2"></i>Accueil
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('client.create-loading') }}">
                                    <i class="fas fa-upload me-2"></i>Nouvelle demande de chargement
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('client.create-unloading') }}">
                                    <i class="fas fa-download me-2"></i>Nouvelle demande de déchargement
                                </a>
                            </li>
                        @endif
                        
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle me-2"></i>{{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu">
                                <li>
                                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-sign-out-alt me-2"></i>Déconnexion
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main style="margin-top: 70px;">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer mt-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h5 class="mb-1"><i class="fas fa-anchor me-2"></i>Port Autonome de Lomé</h5>
                    <p class="mb-0">Gestion numérique des demandes portuaires</p>
                    <p class="mb-0">&copy; {{ date('Y') }} Port Autonome de Lomé. Tous droits réservés.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS Animation -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        // Initialize AOS
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });

        // Add loading animation to buttons (but not navigation buttons or form submit buttons)
        document.querySelectorAll('.btn-custom').forEach(button => {
            // Skip navigation buttons
            if (button.getAttribute('href') && (button.getAttribute('href').includes('/login') || button.getAttribute('href').includes('/register'))) {
                console.log('Bouton de navigation détecté:', button.getAttribute('href'));
                button.addEventListener('click', function(e) {
                    console.log('Clic sur bouton de navigation:', this.getAttribute('href'));
                    // Allow normal navigation
                });
                return;
            }
            
            // Skip form submit buttons
            if (button.type === 'submit' || button.closest('form')) {
                console.log('Bouton de formulaire détecté, pas d\'animation:', button.type);
                return;
            }
            
            button.addEventListener('click', function() {
                const originalText = this.innerHTML;
                this.innerHTML = '<div class="loading-spinner mx-auto"></div>';
                this.disabled = true;
                
                setTimeout(() => {
                    this.innerHTML = originalText;
                    this.disabled = false;
                }, 2000);
            });
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
            // Active le carrousel de fond
            var carousel = document.getElementById('background-carousel');
            if (carousel) {
                var bsCarousel = new bootstrap.Carousel(carousel, {
                    interval: 5000,
                    ride: 'carousel',
                    pause: false,
                    wrap: true
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
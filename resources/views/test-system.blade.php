<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Système - Port Autonome de Lomé</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .test-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .test-section {
            margin-bottom: 2rem;
            padding: 1.5rem;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.1);
        }
        .btn-test {
            margin: 0.5rem;
            border-radius: 25px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-test:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        .status-indicator {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin-right: 8px;
        }
        .status-success { background-color: #28a745; }
        .status-error { background-color: #dc3545; }
        .status-warning { background-color: #ffc107; }
        .test-result {
            background: rgba(0, 0, 0, 0.05);
            border-radius: 8px;
            padding: 1rem;
            margin: 1rem 0;
            font-family: monospace;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="test-card p-4">
                    <div class="text-center mb-4">
                        <i class="fas fa-cogs fa-3x text-primary mb-3"></i>
                        <h1 class="fw-bold text-primary">Test Système Complet</h1>
                        <p class="text-muted">Vérification de toutes les fonctionnalités du système de gestion portuaire</p>
                    </div>

                    <!-- Section Authentification -->
                    <div class="test-section">
                        <h3 class="text-primary mb-3">
                            <i class="fas fa-user-lock me-2"></i>Test d'Authentification
                        </h3>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <h5>Comptes de Test Disponibles:</h5>
                                <div class="mb-3">
                                    <strong>Admin:</strong> admin@port.com / admin123
                                </div>
                                <div class="mb-3">
                                    <strong>Client:</strong> client@port.com / password
                                </div>
                            </div>
                            <div class="col-md-6">
                                <a href="{{ route('auth') }}" class="btn btn-primary btn-test">
                                    <i class="fas fa-sign-in-alt me-2"></i>Page de Connexion
                                </a>
                                <a href="{{ route('welcome') }}" class="btn btn-secondary btn-test">
                                    <i class="fas fa-home me-2"></i>Page d'Accueil
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Section Création de Comptes -->
                    <div class="test-section">
                        <h3 class="text-success mb-3">
                            <i class="fas fa-user-plus me-2"></i>Création de Comptes de Test
                        </h3>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <a href="/create-admin" class="btn btn-warning btn-test w-100">
                                    <i class="fas fa-user-shield me-2"></i>Créer Admin
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="/create-test-client" class="btn btn-info btn-test w-100">
                                    <i class="fas fa-user me-2"></i>Créer Client
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="/list-users" class="btn btn-dark btn-test w-100">
                                    <i class="fas fa-list me-2"></i>Lister Utilisateurs
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Section Tableaux de Bord -->
                    <div class="test-section">
                        <h3 class="text-info mb-3">
                            <i class="fas fa-tachometer-alt me-2"></i>Accès aux Tableaux de Bord
                        </h3>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <h5>Dashboard Admin:</h5>
                                <a href="{{ route('admin.dashboard') }}" class="btn btn-danger btn-test">
                                    <i class="fas fa-user-shield me-2"></i>Dashboard Admin
                                </a>
                                <a href="{{ route('admin.pending-requests') }}" class="btn btn-warning btn-test">
                                    <i class="fas fa-clock me-2"></i>Demandes en Attente
                                </a>
                                <a href="{{ route('admin.statistics') }}" class="btn btn-info btn-test">
                                    <i class="fas fa-chart-bar me-2"></i>Statistiques
                                </a>
                            </div>
                            <div class="col-md-6">
                                <h5>Dashboard Client:</h5>
                                <a href="{{ route('client.dashboard') }}" class="btn btn-success btn-test">
                                    <i class="fas fa-user me-2"></i>Dashboard Client
                                </a>
                                <a href="{{ route('client.create-loading') }}" class="btn btn-primary btn-test">
                                    <i class="fas fa-upload me-2"></i>Demande Chargement
                                </a>
                                <a href="{{ route('client.create-unloading') }}" class="btn btn-secondary btn-test">
                                    <i class="fas fa-download me-2"></i>Demande Déchargement
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Section Tests Fonctionnels -->
                    <div class="test-section">
                        <h3 class="text-warning mb-3">
                            <i class="fas fa-vial me-2"></i>Tests Fonctionnels
                        </h3>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <a href="/test-auth" class="btn btn-outline-primary btn-test w-100">
                                    <i class="fas fa-key me-2"></i>Test Auth
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="/test-middleware" class="btn btn-outline-success btn-test w-100">
                                    <i class="fas fa-shield-alt me-2"></i>Test Middleware
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="/test-request-creation" class="btn btn-outline-warning btn-test w-100">
                                    <i class="fas fa-file-alt me-2"></i>Test Création Demande
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Section Instructions -->
                    <div class="test-section">
                        <h3 class="text-dark mb-3">
                            <i class="fas fa-info-circle me-2"></i>Instructions de Test
                        </h3>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <h5>Test d'Authentification:</h5>
                                <ol>
                                    <li>Cliquez sur "Page de Connexion"</li>
                                    <li>Utilisez les identifiants de test</li>
                                    <li>Vérifiez la redirection vers le bon dashboard</li>
                                </ol>
                            </div>
                            <div class="col-md-6">
                                <h5>Test de Création de Demande:</h5>
                                <ol>
                                    <li>Connectez-vous en tant que client</li>
                                    <li>Accédez au formulaire de demande</li>
                                    <li>Remplissez et soumettez le formulaire</li>
                                    <li>Vérifiez les messages de succès/erreur</li>
                                </ol>
                            </div>
                        </div>
                    </div>

                    <!-- Section Statut Système -->
                    <div class="test-section">
                        <h3 class="text-success mb-3">
                            <i class="fas fa-server me-2"></i>Statut du Système
                        </h3>
                        
                        <div class="row">
                            <div class="col-md-3">
                                <div class="text-center">
                                    <span class="status-indicator status-success"></span>
                                    <strong>Authentification</strong>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-center">
                                    <span class="status-indicator status-success"></span>
                                    <strong>Middleware</strong>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-center">
                                    <span class="status-indicator status-success"></span>
                                    <strong>Formulaires</strong>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-center">
                                    <span class="status-indicator status-success"></span>
                                    <strong>Base de Données</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bouton Retour -->
                    <div class="text-center mt-4">
                        <a href="{{ route('welcome') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-arrow-left me-2"></i>Retour à l'Accueil
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Système - Port Autonome de Lomé</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .test-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .test-section {
            margin-bottom: 2rem;
            padding: 1.5rem;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.1);
        }
        .btn-test {
            margin: 0.5rem;
            border-radius: 25px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-test:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        .status-indicator {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin-right: 8px;
        }
        .status-success { background-color: #28a745; }
        .status-error { background-color: #dc3545; }
        .status-warning { background-color: #ffc107; }
        .test-result {
            background: rgba(0, 0, 0, 0.05);
            border-radius: 8px;
            padding: 1rem;
            margin: 1rem 0;
            font-family: monospace;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="test-card p-4">
                    <div class="text-center mb-4">
                        <i class="fas fa-cogs fa-3x text-primary mb-3"></i>
                        <h1 class="fw-bold text-primary">Test Système Complet</h1>
                        <p class="text-muted">Vérification de toutes les fonctionnalités du système de gestion portuaire</p>
                    </div>

                    <!-- Section Authentification -->
                    <div class="test-section">
                        <h3 class="text-primary mb-3">
                            <i class="fas fa-user-lock me-2"></i>Test d'Authentification
                        </h3>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <h5>Comptes de Test Disponibles:</h5>
                                <div class="mb-3">
                                    <strong>Admin:</strong> admin@port.com / admin123
                                </div>
                                <div class="mb-3">
                                    <strong>Client:</strong> client@port.com / password
                                </div>
                            </div>
                            <div class="col-md-6">
                                <a href="{{ route('auth') }}" class="btn btn-primary btn-test">
                                    <i class="fas fa-sign-in-alt me-2"></i>Page de Connexion
                                </a>
                                <a href="{{ route('welcome') }}" class="btn btn-secondary btn-test">
                                    <i class="fas fa-home me-2"></i>Page d'Accueil
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Section Création de Comptes -->
                    <div class="test-section">
                        <h3 class="text-success mb-3">
                            <i class="fas fa-user-plus me-2"></i>Création de Comptes de Test
                        </h3>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <a href="/create-admin" class="btn btn-warning btn-test w-100">
                                    <i class="fas fa-user-shield me-2"></i>Créer Admin
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="/create-test-client" class="btn btn-info btn-test w-100">
                                    <i class="fas fa-user me-2"></i>Créer Client
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="/list-users" class="btn btn-dark btn-test w-100">
                                    <i class="fas fa-list me-2"></i>Lister Utilisateurs
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Section Tableaux de Bord -->
                    <div class="test-section">
                        <h3 class="text-info mb-3">
                            <i class="fas fa-tachometer-alt me-2"></i>Accès aux Tableaux de Bord
                        </h3>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <h5>Dashboard Admin:</h5>
                                <a href="{{ route('admin.dashboard') }}" class="btn btn-danger btn-test">
                                    <i class="fas fa-user-shield me-2"></i>Dashboard Admin
                                </a>
                                <a href="{{ route('admin.pending-requests') }}" class="btn btn-warning btn-test">
                                    <i class="fas fa-clock me-2"></i>Demandes en Attente
                                </a>
                                <a href="{{ route('admin.statistics') }}" class="btn btn-info btn-test">
                                    <i class="fas fa-chart-bar me-2"></i>Statistiques
                                </a>
                            </div>
                            <div class="col-md-6">
                                <h5>Dashboard Client:</h5>
                                <a href="{{ route('client.dashboard') }}" class="btn btn-success btn-test">
                                    <i class="fas fa-user me-2"></i>Dashboard Client
                                </a>
                                <a href="{{ route('client.create-loading') }}" class="btn btn-primary btn-test">
                                    <i class="fas fa-upload me-2"></i>Demande Chargement
                                </a>
                                <a href="{{ route('client.create-unloading') }}" class="btn btn-secondary btn-test">
                                    <i class="fas fa-download me-2"></i>Demande Déchargement
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Section Tests Fonctionnels -->
                    <div class="test-section">
                        <h3 class="text-warning mb-3">
                            <i class="fas fa-vial me-2"></i>Tests Fonctionnels
                        </h3>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <a href="/test-auth" class="btn btn-outline-primary btn-test w-100">
                                    <i class="fas fa-key me-2"></i>Test Auth
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="/test-middleware" class="btn btn-outline-success btn-test w-100">
                                    <i class="fas fa-shield-alt me-2"></i>Test Middleware
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="/test-request-creation" class="btn btn-outline-warning btn-test w-100">
                                    <i class="fas fa-file-alt me-2"></i>Test Création Demande
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Section Instructions -->
                    <div class="test-section">
                        <h3 class="text-dark mb-3">
                            <i class="fas fa-info-circle me-2"></i>Instructions de Test
                        </h3>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <h5>Test d'Authentification:</h5>
                                <ol>
                                    <li>Cliquez sur "Page de Connexion"</li>
                                    <li>Utilisez les identifiants de test</li>
                                    <li>Vérifiez la redirection vers le bon dashboard</li>
                                </ol>
                            </div>
                            <div class="col-md-6">
                                <h5>Test de Création de Demande:</h5>
                                <ol>
                                    <li>Connectez-vous en tant que client</li>
                                    <li>Accédez au formulaire de demande</li>
                                    <li>Remplissez et soumettez le formulaire</li>
                                    <li>Vérifiez les messages de succès/erreur</li>
                                </ol>
                            </div>
                        </div>
                    </div>

                    <!-- Section Statut Système -->
                    <div class="test-section">
                        <h3 class="text-success mb-3">
                            <i class="fas fa-server me-2"></i>Statut du Système
                        </h3>
                        
                        <div class="row">
                            <div class="col-md-3">
                                <div class="text-center">
                                    <span class="status-indicator status-success"></span>
                                    <strong>Authentification</strong>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-center">
                                    <span class="status-indicator status-success"></span>
                                    <strong>Middleware</strong>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-center">
                                    <span class="status-indicator status-success"></span>
                                    <strong>Formulaires</strong>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-center">
                                    <span class="status-indicator status-success"></span>
                                    <strong>Base de Données</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bouton Retour -->
                    <div class="text-center mt-4">
                        <a href="{{ route('welcome') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-arrow-left me-2"></i>Retour à l'Accueil
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 
 
 
 
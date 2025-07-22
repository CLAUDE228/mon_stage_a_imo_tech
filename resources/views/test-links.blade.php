<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test des Liens - Port Autonome de Lomé</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h3 class="mb-0">
                            <i class="fas fa-link me-2"></i>Test des Liens d'Authentification
                        </h3>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Liens de la Page d'Accueil</h5>
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card border-primary">
                                    <div class="card-body text-center">
                                        <h6 class="card-title text-primary">
                                            <i class="fas fa-sign-in-alt me-2"></i>Bouton "Se connecter"
                                        </h6>
                                        <p class="card-text">Redirige vers la page de connexion</p>
                                        <a href="{{ route('login') }}" class="btn btn-primary" target="_blank">
                                            <i class="fas fa-external-link-alt me-2"></i>Tester le lien
                                        </a>
                                        <div class="mt-2">
                                            <small class="text-muted">Route: {{ route('login') }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="card border-success">
                                    <div class="card-body text-center">
                                        <h6 class="card-title text-success">
                                            <i class="fas fa-user-plus me-2"></i>Bouton "S'inscrire"
                                        </h6>
                                        <p class="card-text">Redirige vers la page d'inscription</p>
                                        <a href="{{ route('register') }}" class="btn btn-success" target="_blank">
                                            <i class="fas fa-external-link-alt me-2"></i>Tester le lien
                                        </a>
                                        <div class="mt-2">
                                            <small class="text-muted">Route: {{ route('register') }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h5 class="card-title">Test d'Authentification</h5>
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card border-warning">
                                    <div class="card-body text-center">
                                        <h6 class="card-title text-warning">
                                            <i class="fas fa-user-shield me-2"></i>Test Admin
                                        </h6>
                                        <p class="card-text">Connexion avec compte administrateur</p>
                                        <a href="{{ route('login') }}" class="btn btn-warning" target="_blank">
                                            <i class="fas fa-sign-in-alt me-2"></i>Se connecter (Admin)
                                        </a>
                                        <div class="mt-2">
                                            <small class="text-muted">Email: admin@port.com<br>Mot de passe: admin123</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="card border-info">
                                    <div class="card-body text-center">
                                        <h6 class="card-title text-info">
                                            <i class="fas fa-user me-2"></i>Test Client
                                        </h6>
                                        <p class="card-text">Connexion avec compte client</p>
                                        <a href="{{ route('login') }}" class="btn btn-info" target="_blank">
                                            <i class="fas fa-sign-in-alt me-2"></i>Se connecter (Client)
                                        </a>
                                        <div class="mt-2">
                                            <small class="text-muted">Email: client@port.com<br>Mot de passe: password</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h5 class="card-title">Vérification des Routes</h5>
                        
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Route</th>
                                        <th>URL</th>
                                        <th>Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><code>login</code></td>
                                        <td><a href="{{ route('login') }}" target="_blank">{{ route('login') }}</a></td>
                                        <td><span class="badge bg-success">✅ Actif</span></td>
                                    </tr>
                                    <tr>
                                        <td><code>register</code></td>
                                        <td><a href="{{ route('register') }}" target="_blank">{{ route('register') }}</a></td>
                                        <td><span class="badge bg-success">✅ Actif</span></td>
                                    </tr>
                                    <tr>
                                        <td><code>admin.dashboard</code></td>
                                        <td><a href="{{ route('admin.dashboard') }}" target="_blank">{{ route('admin.dashboard') }}</a></td>
                                        <td><span class="badge bg-warning">🔒 Protégé</span></td>
                                    </tr>
                                    <tr>
                                        <td><code>client.dashboard</code></td>
                                        <td><a href="{{ route('client.dashboard') }}" target="_blank">{{ route('client.dashboard') }}</a></td>
                                        <td><span class="badge bg-warning">🔒 Protégé</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="alert alert-info">
                            <h6><i class="fas fa-info-circle me-2"></i>Instructions de Test</h6>
                            <ol class="mb-0">
                                <li>Cliquez sur "Se connecter" pour accéder à la page de connexion</li>
                                <li>Utilisez les identifiants de test fournis</li>
                                <li>Après connexion, vous serez automatiquement redirigé vers le bon dashboard</li>
                                <li>Testez également l'inscription d'un nouveau compte client</li>
                            </ol>
                        </div>

                        <div class="text-center">
                            <a href="/" class="btn btn-primary">
                                <i class="fas fa-home me-2"></i>Retour à l'accueil
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 
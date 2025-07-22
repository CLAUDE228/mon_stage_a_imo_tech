<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Simple - Port Autonome de Lomé</title>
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
                            <i class="fas fa-test me-2"></i>Test Simple des Routes
                        </h3>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Test des Routes d'Authentification</h5>
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card border-primary">
                                    <div class="card-body text-center">
                                        <h6 class="card-title text-primary">
                                            <i class="fas fa-sign-in-alt me-2"></i>Route Login
                                        </h6>
                                        <p class="card-text">Test de la route de connexion</p>
                                        <a href="/login" class="btn btn-primary mb-2">
                                            <i class="fas fa-external-link-alt me-2"></i>Aller à /login
                                        </a>
                                        <br>
                                        <a href="{{ route('login') }}" class="btn btn-outline-primary">
                                            <i class="fas fa-external-link-alt me-2"></i>Route Login
                                        </a>
                                        <div class="mt-2">
                                            <small class="text-muted">URL: {{ route('login') }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="card border-success">
                                    <div class="card-body text-center">
                                        <h6 class="card-title text-success">
                                            <i class="fas fa-user-plus me-2"></i>Route Register
                                        </h6>
                                        <p class="card-text">Test de la route d'inscription</p>
                                        <a href="/register" class="btn btn-success mb-2">
                                            <i class="fas fa-external-link-alt me-2"></i>Aller à /register
                                        </a>
                                        <br>
                                        <a href="{{ route('register') }}" class="btn btn-outline-success">
                                            <i class="fas fa-external-link-alt me-2"></i>Route Register
                                        </a>
                                        <div class="mt-2">
                                            <small class="text-muted">URL: {{ route('register') }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h5 class="card-title">Informations des Routes</h5>
                        
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Route</th>
                                        <th>URL</th>
                                        <th>Méthode</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><code>login</code></td>
                                        <td><code>{{ route('login') }}</code></td>
                                        <td><span class="badge bg-info">GET</span></td>
                                        <td><code>AuthController@showLoginForm</code></td>
                                    </tr>
                                    <tr>
                                        <td><code>login.post</code></td>
                                        <td><code>{{ route('login.post') }}</code></td>
                                        <td><span class="badge bg-warning">POST</span></td>
                                        <td><code>AuthController@login</code></td>
                                    </tr>
                                    <tr>
                                        <td><code>register</code></td>
                                        <td><code>{{ route('register') }}</code></td>
                                        <td><span class="badge bg-info">GET</span></td>
                                        <td><code>AuthController@showRegistrationForm</code></td>
                                    </tr>
                                    <tr>
                                        <td><code>register.post</code></td>
                                        <td><code>{{ route('register.post') }}</code></td>
                                        <td><span class="badge bg-warning">POST</span></td>
                                        <td><code>AuthController@register</code></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="alert alert-info">
                            <h6><i class="fas fa-info-circle me-2"></i>Instructions</h6>
                            <ol class="mb-0">
                                <li>Cliquez sur les boutons pour tester les routes</li>
                                <li>Vérifiez que vous arrivez sur les bonnes pages</li>
                                <li>Testez les formulaires de connexion et d'inscription</li>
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
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Simple - Port Autonome de Lomé</title>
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
                            <i class="fas fa-test me-2"></i>Test Simple des Routes
                        </h3>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Test des Routes d'Authentification</h5>
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card border-primary">
                                    <div class="card-body text-center">
                                        <h6 class="card-title text-primary">
                                            <i class="fas fa-sign-in-alt me-2"></i>Route Login
                                        </h6>
                                        <p class="card-text">Test de la route de connexion</p>
                                        <a href="/login" class="btn btn-primary mb-2">
                                            <i class="fas fa-external-link-alt me-2"></i>Aller à /login
                                        </a>
                                        <br>
                                        <a href="{{ route('login') }}" class="btn btn-outline-primary">
                                            <i class="fas fa-external-link-alt me-2"></i>Route Login
                                        </a>
                                        <div class="mt-2">
                                            <small class="text-muted">URL: {{ route('login') }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="card border-success">
                                    <div class="card-body text-center">
                                        <h6 class="card-title text-success">
                                            <i class="fas fa-user-plus me-2"></i>Route Register
                                        </h6>
                                        <p class="card-text">Test de la route d'inscription</p>
                                        <a href="/register" class="btn btn-success mb-2">
                                            <i class="fas fa-external-link-alt me-2"></i>Aller à /register
                                        </a>
                                        <br>
                                        <a href="{{ route('register') }}" class="btn btn-outline-success">
                                            <i class="fas fa-external-link-alt me-2"></i>Route Register
                                        </a>
                                        <div class="mt-2">
                                            <small class="text-muted">URL: {{ route('register') }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h5 class="card-title">Informations des Routes</h5>
                        
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Route</th>
                                        <th>URL</th>
                                        <th>Méthode</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><code>login</code></td>
                                        <td><code>{{ route('login') }}</code></td>
                                        <td><span class="badge bg-info">GET</span></td>
                                        <td><code>AuthController@showLoginForm</code></td>
                                    </tr>
                                    <tr>
                                        <td><code>login.post</code></td>
                                        <td><code>{{ route('login.post') }}</code></td>
                                        <td><span class="badge bg-warning">POST</span></td>
                                        <td><code>AuthController@login</code></td>
                                    </tr>
                                    <tr>
                                        <td><code>register</code></td>
                                        <td><code>{{ route('register') }}</code></td>
                                        <td><span class="badge bg-info">GET</span></td>
                                        <td><code>AuthController@showRegistrationForm</code></td>
                                    </tr>
                                    <tr>
                                        <td><code>register.post</code></td>
                                        <td><code>{{ route('register.post') }}</code></td>
                                        <td><span class="badge bg-warning">POST</span></td>
                                        <td><code>AuthController@register</code></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="alert alert-info">
                            <h6><i class="fas fa-info-circle me-2"></i>Instructions</h6>
                            <ol class="mb-0">
                                <li>Cliquez sur les boutons pour tester les routes</li>
                                <li>Vérifiez que vous arrivez sur les bonnes pages</li>
                                <li>Testez les formulaires de connexion et d'inscription</li>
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
 
 
 
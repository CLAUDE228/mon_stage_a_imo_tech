<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Connexion - Port Autonome de Lomé</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            min-height: 100vh;
            padding: 20px;
        }
        .test-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }
        .btn-test {
            margin: 10px;
            padding: 12px 24px;
            border-radius: 25px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }
        .btn-primary-test {
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            color: white;
            border: none;
        }
        .btn-success-test {
            background: linear-gradient(135deg, #059669, #10b981);
            color: white;
            border: none;
        }
        .btn-warning-test {
            background: linear-gradient(135deg, #d97706, #f59e0b);
            color: white;
            border: none;
        }
        .btn-test:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
            color: white;
            text-decoration: none;
        }
        .account-card {
            background: #f8f9fa;
            border-left: 4px solid #007bff;
            padding: 15px;
            margin: 10px 0;
            border-radius: 5px;
        }
        .account-card h6 {
            color: #007bff;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="test-card">
                    <h2 class="text-center mb-4">
                        <i class="fas fa-sign-in-alt me-2 text-primary"></i>Test de Connexion
                    </h2>
                    
                    <div class="alert alert-info">
                        <h6><i class="fas fa-info-circle me-2"></i>Objectif du Test</h6>
                        <p class="mb-0">Vérifier que la connexion fonctionne et redirige vers le bon dashboard selon le rôle de l'utilisateur.</p>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <h6><i class="fas fa-exclamation-triangle me-2"></i>Erreurs de validation :</h6>
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-lg-6 col-md-12 mb-4">
                            <h5><i class="fas fa-list-ol me-2"></i>Étapes du Test</h5>
                            <div class="account-card">
                                <h6>1. Choisir un compte de test</h6>
                                <small>Admin ou Client selon le dashboard à tester</small>
                            </div>
                            <div class="account-card">
                                <h6>2. Remplir le formulaire</h6>
                                <small>Utiliser les identifiants du compte choisi</small>
                            </div>
                            <div class="account-card">
                                <h6>3. Cliquer sur "Se connecter"</h6>
                                <small>Le formulaire sera envoyé à la route login.post</small>
                            </div>
                            <div class="account-card">
                                <h6>4. Vérifier la redirection</h6>
                                <small>Admin → /admin/dashboard, Client → /client/dashboard</small>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-12 mb-4">
                            <h5><i class="fas fa-users me-2"></i>Comptes de Test</h5>
                            <div class="account-card">
                                <h6>👑 Admin</h6>
                                <small><strong>Email :</strong> admin@portdelome.tg</small><br>
                                <small><strong>Mot de passe :</strong> password123</small><br>
                                <small><strong>Redirection :</strong> Dashboard Admin</small>
                            </div>
                            <div class="account-card">
                                <h6>👤 Client</h6>
                                <small><strong>Email :</strong> client@portdelome.tg</small><br>
                                <small><strong>Mot de passe :</strong> password123</small><br>
                                <small><strong>Redirection :</strong> Dashboard Client</small>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <h5><i class="fas fa-sign-in-alt me-2"></i>Formulaire de Connexion</h5>
                    <form method="POST" action="{{ route('login.post') }}">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold">
                                <i class="fas fa-envelope me-2"></i>Adresse email
                            </label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email') }}" required autofocus
                                   placeholder="votre@email.com">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-bold">
                                <i class="fas fa-lock me-2"></i>Mot de passe
                            </label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                   id="password" name="password" required placeholder="Votre mot de passe">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                            <label class="form-check-label" for="remember">
                                Se souvenir de moi
                            </label>
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-sign-in-alt me-2"></i>TESTER LA CONNEXION
                            </button>
                        </div>
                    </form>

                    <hr class="my-4">

                    <div class="text-center">
                        <h5>Liens de Test</h5>
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            <a href="{{ route('login') }}" class="btn-test btn-primary-test mb-2">
                                <i class="fas fa-external-link-alt me-2"></i>Page de connexion normale
                            </a>
                            <a href="{{ route('register') }}" class="btn-test btn-success-test mb-2">
                                <i class="fas fa-user-plus me-2"></i>Page d'inscription
                            </a>
                            <a href="/" class="btn-test btn-warning-test mb-2">
                                <i class="fas fa-home me-2"></i>Accueil
                            </a>
                        </div>
                    </div>

                    <div class="mt-4">
                        <h6><i class="fas fa-code me-2"></i>Informations Techniques</h6>
                        <ul class="list-unstyled">
                            <li><strong>Route POST :</strong> {{ route('login.post') }}</li>
                            <li><strong>Route GET :</strong> {{ route('login') }}</li>
                            <li><strong>Dashboard Admin :</strong> {{ route('admin.dashboard') }}</li>
                            <li><strong>Dashboard Client :</strong> {{ route('client.dashboard') }}</li>
                            <li><strong>Redirection Admin :</strong> Si role.name === 'admin'</li>
                            <li><strong>Redirection Client :</strong> Sinon (par défaut)</li>
                        </ul>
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
    <title>Test Connexion - Port Autonome de Lomé</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            min-height: 100vh;
            padding: 20px;
        }
        .test-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }
        .btn-test {
            margin: 10px;
            padding: 12px 24px;
            border-radius: 25px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }
        .btn-primary-test {
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            color: white;
            border: none;
        }
        .btn-success-test {
            background: linear-gradient(135deg, #059669, #10b981);
            color: white;
            border: none;
        }
        .btn-warning-test {
            background: linear-gradient(135deg, #d97706, #f59e0b);
            color: white;
            border: none;
        }
        .btn-test:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
            color: white;
            text-decoration: none;
        }
        .account-card {
            background: #f8f9fa;
            border-left: 4px solid #007bff;
            padding: 15px;
            margin: 10px 0;
            border-radius: 5px;
        }
        .account-card h6 {
            color: #007bff;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="test-card">
                    <h2 class="text-center mb-4">
                        <i class="fas fa-sign-in-alt me-2 text-primary"></i>Test de Connexion
                    </h2>
                    
                    <div class="alert alert-info">
                        <h6><i class="fas fa-info-circle me-2"></i>Objectif du Test</h6>
                        <p class="mb-0">Vérifier que la connexion fonctionne et redirige vers le bon dashboard selon le rôle de l'utilisateur.</p>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <h6><i class="fas fa-exclamation-triangle me-2"></i>Erreurs de validation :</h6>
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-lg-6 col-md-12 mb-4">
                            <h5><i class="fas fa-list-ol me-2"></i>Étapes du Test</h5>
                            <div class="account-card">
                                <h6>1. Choisir un compte de test</h6>
                                <small>Admin ou Client selon le dashboard à tester</small>
                            </div>
                            <div class="account-card">
                                <h6>2. Remplir le formulaire</h6>
                                <small>Utiliser les identifiants du compte choisi</small>
                            </div>
                            <div class="account-card">
                                <h6>3. Cliquer sur "Se connecter"</h6>
                                <small>Le formulaire sera envoyé à la route login.post</small>
                            </div>
                            <div class="account-card">
                                <h6>4. Vérifier la redirection</h6>
                                <small>Admin → /admin/dashboard, Client → /client/dashboard</small>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-12 mb-4">
                            <h5><i class="fas fa-users me-2"></i>Comptes de Test</h5>
                            <div class="account-card">
                                <h6>👑 Admin</h6>
                                <small><strong>Email :</strong> admin@portdelome.tg</small><br>
                                <small><strong>Mot de passe :</strong> password123</small><br>
                                <small><strong>Redirection :</strong> Dashboard Admin</small>
                            </div>
                            <div class="account-card">
                                <h6>👤 Client</h6>
                                <small><strong>Email :</strong> client@portdelome.tg</small><br>
                                <small><strong>Mot de passe :</strong> password123</small><br>
                                <small><strong>Redirection :</strong> Dashboard Client</small>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <h5><i class="fas fa-sign-in-alt me-2"></i>Formulaire de Connexion</h5>
                    <form method="POST" action="{{ route('login.post') }}">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold">
                                <i class="fas fa-envelope me-2"></i>Adresse email
                            </label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email') }}" required autofocus
                                   placeholder="votre@email.com">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-bold">
                                <i class="fas fa-lock me-2"></i>Mot de passe
                            </label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                   id="password" name="password" required placeholder="Votre mot de passe">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                            <label class="form-check-label" for="remember">
                                Se souvenir de moi
                            </label>
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-sign-in-alt me-2"></i>TESTER LA CONNEXION
                            </button>
                        </div>
                    </form>

                    <hr class="my-4">

                    <div class="text-center">
                        <h5>Liens de Test</h5>
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            <a href="{{ route('login') }}" class="btn-test btn-primary-test mb-2">
                                <i class="fas fa-external-link-alt me-2"></i>Page de connexion normale
                            </a>
                            <a href="{{ route('register') }}" class="btn-test btn-success-test mb-2">
                                <i class="fas fa-user-plus me-2"></i>Page d'inscription
                            </a>
                            <a href="/" class="btn-test btn-warning-test mb-2">
                                <i class="fas fa-home me-2"></i>Accueil
                            </a>
                        </div>
                    </div>

                    <div class="mt-4">
                        <h6><i class="fas fa-code me-2"></i>Informations Techniques</h6>
                        <ul class="list-unstyled">
                            <li><strong>Route POST :</strong> {{ route('login.post') }}</li>
                            <li><strong>Route GET :</strong> {{ route('login') }}</li>
                            <li><strong>Dashboard Admin :</strong> {{ route('admin.dashboard') }}</li>
                            <li><strong>Dashboard Client :</strong> {{ route('client.dashboard') }}</li>
                            <li><strong>Redirection Admin :</strong> Si role.name === 'admin'</li>
                            <li><strong>Redirection Client :</strong> Sinon (par défaut)</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 
 
 
 
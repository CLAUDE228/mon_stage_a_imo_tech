<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Inscription Simple - Port Autonome de Lomé</title>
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
        .btn-test:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
            color: white;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="test-card">
                    <h2 class="text-center mb-4">
                        <i class="fas fa-user-plus me-2"></i>Test d'Inscription Simple
                    </h2>
                    
                    <div class="alert alert-info">
                        <h6><i class="fas fa-info-circle me-2"></i>Instructions</h6>
                        <p class="mb-0">Cette page teste l'inscription normale sans JavaScript complexe. Remplissez le formulaire et cliquez sur "Créer mon compte".</p>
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

                    <form method="POST" action="{{ route('register.post') }}">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label fw-bold">
                                    <i class="fas fa-user me-2"></i>Nom complet
                                </label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name', 'Test User') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="phone_number" class="form-label fw-bold">
                                    <i class="fas fa-phone me-2"></i>Numéro de téléphone
                                </label>
                                <input type="tel" class="form-control @error('phone_number') is-invalid @enderror" 
                                       id="phone_number" name="phone_number" value="{{ old('phone_number', '+22812345678') }}" required>
                                @error('phone_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold">
                                <i class="fas fa-envelope me-2"></i>Adresse email
                            </label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email', 'test' . time() . '@example.com') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label fw-bold">
                                    <i class="fas fa-lock me-2"></i>Mot de passe
                                </label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                       id="password" name="password" value="password123" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="password_confirmation" class="form-label fw-bold">
                                    <i class="fas fa-lock me-2"></i>Confirmer le mot de passe
                                </label>
                                <input type="password" class="form-control" 
                                       id="password_confirmation" name="password_confirmation" value="password123" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="role_id" class="form-label fw-bold">
                                <i class="fas fa-user-tag me-2"></i>Type de compte
                            </label>
                            <select class="form-select @error('role_id') is-invalid @enderror" 
                                    id="role_id" name="role_id" required>
                                <option value="">Choisissez votre type de compte</option>
                                <option value="6" selected>Client</option>
                            </select>
                            @error('role_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="terms" name="terms" required checked>
                            <label class="form-check-label" for="terms">
                                J'accepte les conditions d'utilisation
                            </label>
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-user-plus me-2"></i>Créer mon compte
                            </button>
                        </div>
                    </form>

                    <hr class="my-4">

                    <div class="text-center">
                        <h5>Liens de Test</h5>
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            <a href="{{ route('register') }}" class="btn-test btn-success-test">
                                <i class="fas fa-external-link-alt me-2"></i>Page d'inscription normale
                            </a>
                            <a href="{{ route('login') }}" class="btn-test btn-success-test">
                                <i class="fas fa-sign-in-alt me-2"></i>Page de connexion
                            </a>
                            <a href="/" class="btn-test btn-primary-test">
                                <i class="fas fa-home me-2"></i>Accueil
                            </a>
                        </div>
                    </div>

                    <div class="mt-4">
                        <h6>Informations de Debug :</h6>
                        <ul class="list-unstyled">
                            <li><strong>Route POST :</strong> {{ route('register.post') }}</li>
                            <li><strong>Route GET :</strong> {{ route('register') }}</li>
                            <li><strong>Token CSRF :</strong> {{ csrf_token() }}</li>
                            <li><strong>Email généré :</strong> test{{ time() }}@example.com</li>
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
    <title>Test Inscription Simple - Port Autonome de Lomé</title>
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
        .btn-test:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
            color: white;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="test-card">
                    <h2 class="text-center mb-4">
                        <i class="fas fa-user-plus me-2"></i>Test d'Inscription Simple
                    </h2>
                    
                    <div class="alert alert-info">
                        <h6><i class="fas fa-info-circle me-2"></i>Instructions</h6>
                        <p class="mb-0">Cette page teste l'inscription normale sans JavaScript complexe. Remplissez le formulaire et cliquez sur "Créer mon compte".</p>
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

                    <form method="POST" action="{{ route('register.post') }}">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label fw-bold">
                                    <i class="fas fa-user me-2"></i>Nom complet
                                </label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name', 'Test User') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="phone_number" class="form-label fw-bold">
                                    <i class="fas fa-phone me-2"></i>Numéro de téléphone
                                </label>
                                <input type="tel" class="form-control @error('phone_number') is-invalid @enderror" 
                                       id="phone_number" name="phone_number" value="{{ old('phone_number', '+22812345678') }}" required>
                                @error('phone_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold">
                                <i class="fas fa-envelope me-2"></i>Adresse email
                            </label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email', 'test' . time() . '@example.com') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label fw-bold">
                                    <i class="fas fa-lock me-2"></i>Mot de passe
                                </label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                       id="password" name="password" value="password123" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="password_confirmation" class="form-label fw-bold">
                                    <i class="fas fa-lock me-2"></i>Confirmer le mot de passe
                                </label>
                                <input type="password" class="form-control" 
                                       id="password_confirmation" name="password_confirmation" value="password123" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="role_id" class="form-label fw-bold">
                                <i class="fas fa-user-tag me-2"></i>Type de compte
                            </label>
                            <select class="form-select @error('role_id') is-invalid @enderror" 
                                    id="role_id" name="role_id" required>
                                <option value="">Choisissez votre type de compte</option>
                                <option value="6" selected>Client</option>
                            </select>
                            @error('role_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="terms" name="terms" required checked>
                            <label class="form-check-label" for="terms">
                                J'accepte les conditions d'utilisation
                            </label>
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-user-plus me-2"></i>Créer mon compte
                            </button>
                        </div>
                    </form>

                    <hr class="my-4">

                    <div class="text-center">
                        <h5>Liens de Test</h5>
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            <a href="{{ route('register') }}" class="btn-test btn-success-test">
                                <i class="fas fa-external-link-alt me-2"></i>Page d'inscription normale
                            </a>
                            <a href="{{ route('login') }}" class="btn-test btn-success-test">
                                <i class="fas fa-sign-in-alt me-2"></i>Page de connexion
                            </a>
                            <a href="/" class="btn-test btn-primary-test">
                                <i class="fas fa-home me-2"></i>Accueil
                            </a>
                        </div>
                    </div>

                    <div class="mt-4">
                        <h6>Informations de Debug :</h6>
                        <ul class="list-unstyled">
                            <li><strong>Route POST :</strong> {{ route('register.post') }}</li>
                            <li><strong>Route GET :</strong> {{ route('register') }}</li>
                            <li><strong>Token CSRF :</strong> {{ csrf_token() }}</li>
                            <li><strong>Email généré :</strong> test{{ time() }}@example.com</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 
 
 
 
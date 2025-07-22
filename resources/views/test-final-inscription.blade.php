<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Final Inscription - Port Autonome de Lomé</title>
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
        .step {
            background: #f8f9fa;
            border-left: 4px solid #007bff;
            padding: 15px;
            margin: 10px 0;
            border-radius: 5px;
        }
        .step h6 {
            color: #007bff;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="test-card">
                    <h2 class="text-center mb-4">
                        <i class="fas fa-check-circle me-2 text-success"></i>Test Final - Inscription
                    </h2>
                    
                    <div class="alert alert-success">
                        <h6><i class="fas fa-info-circle me-2"></i>Objectif du Test</h6>
                        <p class="mb-0">Vérifier que l'inscription fonctionne parfaitement : données enregistrées en base + redirection vers connexion.</p>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <h5><i class="fas fa-list-ol me-2"></i>Étapes du Test</h5>
                            <div class="step">
                                <h6>1. Remplir le formulaire</h6>
                                <small>Utilisez les données pré-remplies ou vos propres données</small>
                            </div>
                            <div class="step">
                                <h6>2. Cliquer sur "Créer mon compte"</h6>
                                <small>Le formulaire sera envoyé à la route register.post</small>
                            </div>
                            <div class="step">
                                <h6>3. Vérifier la redirection</h6>
                                <small>Vous devez être redirigé vers la page de connexion</small>
                            </div>
                            <div class="step">
                                <h6>4. Vérifier le message</h6>
                                <small>Un message de succès doit s'afficher sur la page de connexion</small>
                            </div>
                            <div class="step">
                                <h6>5. Se connecter</h6>
                                <small>Utilisez les identifiants que vous venez de créer</small>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <h5><i class="fas fa-database me-2"></i>Vérifications Base de Données</h5>
                            <div class="step">
                                <h6>✅ Table users</h6>
                                <small>L'utilisateur doit être créé avec le bon rôle (ID: 6)</small>
                            </div>
                            <div class="step">
                                <h6>✅ Mot de passe hashé</h6>
                                <small>Le mot de passe doit être correctement hashé</small>
                            </div>
                            <div class="step">
                                <h6>✅ Email unique</h6>
                                <small>L'email ne doit pas déjà exister en base</small>
                            </div>
                            <div class="step">
                                <h6>✅ Redirection</h6>
                                <small>Pas de connexion automatique, redirection vers login</small>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <h5><i class="fas fa-user-plus me-2"></i>Formulaire de Test</h5>
                    <form method="POST" action="{{ route('register.post') }}">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label fw-bold">
                                    <i class="fas fa-user me-2"></i>Nom complet
                                </label>
                                <input type="text" class="form-control" 
                                       id="name" name="name" value="Test Final User" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="phone_number" class="form-label fw-bold">
                                    <i class="fas fa-phone me-2"></i>Numéro de téléphone
                                </label>
                                <input type="tel" class="form-control" 
                                       id="phone_number" name="phone_number" value="+22899999999" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold">
                                <i class="fas fa-envelope me-2"></i>Adresse email
                            </label>
                            <input type="email" class="form-control" 
                                   id="email" name="email" value="testfinal{{ time() }}@example.com" required>
                            <small class="text-muted">Email unique généré automatiquement</small>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label fw-bold">
                                    <i class="fas fa-lock me-2"></i>Mot de passe
                                </label>
                                <input type="password" class="form-control" 
                                       id="password" name="password" value="password123" required>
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
                            <select class="form-select" id="role_id" name="role_id" required>
                                <option value="6" selected>Client</option>
                            </select>
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="terms" name="terms" required checked>
                            <label class="form-check-label" for="terms">
                                J'accepte les conditions d'utilisation
                            </label>
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-user-plus me-2"></i>TESTER L'INSCRIPTION
                            </button>
                        </div>
                    </form>

                    <hr class="my-4">

                    <div class="text-center">
                        <h5>Liens de Test</h5>
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            <a href="{{ route('register') }}" class="btn-test btn-primary-test">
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
                        <h6><i class="fas fa-code me-2"></i>Informations Techniques</h6>
                        <ul class="list-unstyled">
                            <li><strong>Route POST :</strong> {{ route('register.post') }}</li>
                            <li><strong>Route GET :</strong> {{ route('register') }}</li>
                            <li><strong>Redirection après inscription :</strong> {{ route('login') }}</li>
                            <li><strong>Rôle client ID :</strong> 6</li>
                            <li><strong>Email généré :</strong> testfinal{{ time() }}@example.com</li>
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
    <title>Test Final Inscription - Port Autonome de Lomé</title>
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
        .step {
            background: #f8f9fa;
            border-left: 4px solid #007bff;
            padding: 15px;
            margin: 10px 0;
            border-radius: 5px;
        }
        .step h6 {
            color: #007bff;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="test-card">
                    <h2 class="text-center mb-4">
                        <i class="fas fa-check-circle me-2 text-success"></i>Test Final - Inscription
                    </h2>
                    
                    <div class="alert alert-success">
                        <h6><i class="fas fa-info-circle me-2"></i>Objectif du Test</h6>
                        <p class="mb-0">Vérifier que l'inscription fonctionne parfaitement : données enregistrées en base + redirection vers connexion.</p>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <h5><i class="fas fa-list-ol me-2"></i>Étapes du Test</h5>
                            <div class="step">
                                <h6>1. Remplir le formulaire</h6>
                                <small>Utilisez les données pré-remplies ou vos propres données</small>
                            </div>
                            <div class="step">
                                <h6>2. Cliquer sur "Créer mon compte"</h6>
                                <small>Le formulaire sera envoyé à la route register.post</small>
                            </div>
                            <div class="step">
                                <h6>3. Vérifier la redirection</h6>
                                <small>Vous devez être redirigé vers la page de connexion</small>
                            </div>
                            <div class="step">
                                <h6>4. Vérifier le message</h6>
                                <small>Un message de succès doit s'afficher sur la page de connexion</small>
                            </div>
                            <div class="step">
                                <h6>5. Se connecter</h6>
                                <small>Utilisez les identifiants que vous venez de créer</small>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <h5><i class="fas fa-database me-2"></i>Vérifications Base de Données</h5>
                            <div class="step">
                                <h6>✅ Table users</h6>
                                <small>L'utilisateur doit être créé avec le bon rôle (ID: 6)</small>
                            </div>
                            <div class="step">
                                <h6>✅ Mot de passe hashé</h6>
                                <small>Le mot de passe doit être correctement hashé</small>
                            </div>
                            <div class="step">
                                <h6>✅ Email unique</h6>
                                <small>L'email ne doit pas déjà exister en base</small>
                            </div>
                            <div class="step">
                                <h6>✅ Redirection</h6>
                                <small>Pas de connexion automatique, redirection vers login</small>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <h5><i class="fas fa-user-plus me-2"></i>Formulaire de Test</h5>
                    <form method="POST" action="{{ route('register.post') }}">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label fw-bold">
                                    <i class="fas fa-user me-2"></i>Nom complet
                                </label>
                                <input type="text" class="form-control" 
                                       id="name" name="name" value="Test Final User" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="phone_number" class="form-label fw-bold">
                                    <i class="fas fa-phone me-2"></i>Numéro de téléphone
                                </label>
                                <input type="tel" class="form-control" 
                                       id="phone_number" name="phone_number" value="+22899999999" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold">
                                <i class="fas fa-envelope me-2"></i>Adresse email
                            </label>
                            <input type="email" class="form-control" 
                                   id="email" name="email" value="testfinal{{ time() }}@example.com" required>
                            <small class="text-muted">Email unique généré automatiquement</small>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label fw-bold">
                                    <i class="fas fa-lock me-2"></i>Mot de passe
                                </label>
                                <input type="password" class="form-control" 
                                       id="password" name="password" value="password123" required>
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
                            <select class="form-select" id="role_id" name="role_id" required>
                                <option value="6" selected>Client</option>
                            </select>
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="terms" name="terms" required checked>
                            <label class="form-check-label" for="terms">
                                J'accepte les conditions d'utilisation
                            </label>
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-user-plus me-2"></i>TESTER L'INSCRIPTION
                            </button>
                        </div>
                    </form>

                    <hr class="my-4">

                    <div class="text-center">
                        <h5>Liens de Test</h5>
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            <a href="{{ route('register') }}" class="btn-test btn-primary-test">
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
                        <h6><i class="fas fa-code me-2"></i>Informations Techniques</h6>
                        <ul class="list-unstyled">
                            <li><strong>Route POST :</strong> {{ route('register.post') }}</li>
                            <li><strong>Route GET :</strong> {{ route('register') }}</li>
                            <li><strong>Redirection après inscription :</strong> {{ route('login') }}</li>
                            <li><strong>Rôle client ID :</strong> 6</li>
                            <li><strong>Email généré :</strong> testfinal{{ time() }}@example.com</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 
 
 
 
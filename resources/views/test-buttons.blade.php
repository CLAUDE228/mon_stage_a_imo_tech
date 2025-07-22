<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Boutons - Port Autonome de Lomé</title>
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
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="test-card">
                    <h2 class="text-center mb-4">
                        <i class="fas fa-bug me-2"></i>Test des Boutons
                    </h2>
                    
                    <div class="alert alert-info">
                        <h6><i class="fas fa-info-circle me-2"></i>Instructions</h6>
                        <p class="mb-0">Cliquez sur les boutons ci-dessous pour tester la navigation. Ouvrez la console du navigateur (F12) pour voir les logs.</p>
                    </div>

                    <div class="text-center mb-4">
                        <h5>Boutons de Navigation</h5>
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            <a href="{{ route('login') }}" class="btn-test btn-success-test" onclick="console.log('Clic sur Login');">
                                <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                            </a>
                            <a href="{{ route('register') }}" class="btn-test btn-primary-test" onclick="console.log('Clic sur Register');">
                                <i class="fas fa-user-plus me-2"></i>Créer un compte
                            </a>
                        </div>
                    </div>

                    <div class="text-center mb-4">
                        <h5>Boutons de Test</h5>
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            <a href="/test-register-page" class="btn-test btn-warning-test">
                                <i class="fas fa-bug me-2"></i>Test Inscription
                            </a>
                            <a href="/test-simple" class="btn-test btn-warning-test">
                                <i class="fas fa-link me-2"></i>Page de Test
                            </a>
                        </div>
                    </div>

                    <div class="text-center mb-4">
                        <h5>URLs Directes</h5>
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            <a href="/login" class="btn-test btn-success-test">
                                <i class="fas fa-external-link-alt me-2"></i>/login
                            </a>
                            <a href="/register" class="btn-test btn-primary-test">
                                <i class="fas fa-external-link-alt me-2"></i>/register
                            </a>
                        </div>
                    </div>

                    <div class="text-center">
                        <a href="/" class="btn-test btn-warning-test">
                            <i class="fas fa-home me-2"></i>Retour à l'accueil
                        </a>
                    </div>
                </div>

                <div class="test-card">
                    <h5><i class="fas fa-code me-2"></i>Informations de Debug</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Routes disponibles :</h6>
                            <ul class="list-unstyled">
                                <li><code>login</code> → {{ route('login') }}</li>
                                <li><code>register</code> → {{ route('register') }}</li>
                                <li><code>register.post</code> → {{ route('register.post') }}</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6>Test de connexion :</h6>
                            <p class="mb-1"><strong>Admin :</strong> admin@portdelome.tg / password123</p>
                            <p class="mb-1"><strong>Client :</strong> client@portdelome.tg / password123</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        console.log('Page de test des boutons chargée');
        
        // Test des clics sur tous les liens
        document.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function(e) {
                console.log('Clic détecté sur:', this.href);
                console.log('Texte du lien:', this.textContent.trim());
            });
        });
    </script>
</body>
</html> 
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Boutons - Port Autonome de Lomé</title>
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
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="test-card">
                    <h2 class="text-center mb-4">
                        <i class="fas fa-bug me-2"></i>Test des Boutons
                    </h2>
                    
                    <div class="alert alert-info">
                        <h6><i class="fas fa-info-circle me-2"></i>Instructions</h6>
                        <p class="mb-0">Cliquez sur les boutons ci-dessous pour tester la navigation. Ouvrez la console du navigateur (F12) pour voir les logs.</p>
                    </div>

                    <div class="text-center mb-4">
                        <h5>Boutons de Navigation</h5>
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            <a href="{{ route('login') }}" class="btn-test btn-success-test" onclick="console.log('Clic sur Login');">
                                <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                            </a>
                            <a href="{{ route('register') }}" class="btn-test btn-primary-test" onclick="console.log('Clic sur Register');">
                                <i class="fas fa-user-plus me-2"></i>Créer un compte
                            </a>
                        </div>
                    </div>

                    <div class="text-center mb-4">
                        <h5>Boutons de Test</h5>
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            <a href="/test-register-page" class="btn-test btn-warning-test">
                                <i class="fas fa-bug me-2"></i>Test Inscription
                            </a>
                            <a href="/test-simple" class="btn-test btn-warning-test">
                                <i class="fas fa-link me-2"></i>Page de Test
                            </a>
                        </div>
                    </div>

                    <div class="text-center mb-4">
                        <h5>URLs Directes</h5>
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            <a href="/login" class="btn-test btn-success-test">
                                <i class="fas fa-external-link-alt me-2"></i>/login
                            </a>
                            <a href="/register" class="btn-test btn-primary-test">
                                <i class="fas fa-external-link-alt me-2"></i>/register
                            </a>
                        </div>
                    </div>

                    <div class="text-center">
                        <a href="/" class="btn-test btn-warning-test">
                            <i class="fas fa-home me-2"></i>Retour à l'accueil
                        </a>
                    </div>
                </div>

                <div class="test-card">
                    <h5><i class="fas fa-code me-2"></i>Informations de Debug</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Routes disponibles :</h6>
                            <ul class="list-unstyled">
                                <li><code>login</code> → {{ route('login') }}</li>
                                <li><code>register</code> → {{ route('register') }}</li>
                                <li><code>register.post</code> → {{ route('register.post') }}</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6>Test de connexion :</h6>
                            <p class="mb-1"><strong>Admin :</strong> admin@portdelome.tg / password123</p>
                            <p class="mb-1"><strong>Client :</strong> client@portdelome.tg / password123</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        console.log('Page de test des boutons chargée');
        
        // Test des clics sur tous les liens
        document.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function(e) {
                console.log('Clic détecté sur:', this.href);
                console.log('Texte du lien:', this.textContent.trim());
            });
        });
    </script>
</body>
</html> 
 
 
 
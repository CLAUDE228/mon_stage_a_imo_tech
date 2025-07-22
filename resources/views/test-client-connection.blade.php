<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Connexion Client - Port Autonome de Lomé</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .test-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
        }
        .status-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        .status-card:hover {
            transform: translateY(-5px);
        }
        .btn-test {
            border-radius: 25px;
            padding: 10px 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-test:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="test-container p-5">
                    <div class="text-center mb-5">
                        <h1 class="display-4 fw-bold text-primary mb-3">
                            <i class="fas fa-ship me-3"></i>Test Connexion Client
                        </h1>
                        <p class="lead text-muted">Vérification du système de gestion portuaire</p>
                    </div>

                    <!-- Test de connexion -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card status-card h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-user-check fa-3x text-success mb-3"></i>
                                    <h5 class="card-title">Test Connexion</h5>
                                    <p class="card-text">Vérifier l'authentification client</p>
                                    <a href="{{ route('login') }}" class="btn btn-success btn-test">
                                        <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card status-card h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-user-plus fa-3x text-primary mb-3"></i>
                                    <h5 class="card-title">Test Inscription</h5>
                                    <p class="card-text">Créer un nouveau compte client</p>
                                    <a href="{{ route('login') }}" class="btn btn-primary btn-test">
                                        <i class="fas fa-user-plus me-2"></i>S'inscrire
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Test des formulaires -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card status-card h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-upload fa-3x text-warning mb-3"></i>
                                    <h5 class="card-title">Test Chargement</h5>
                                    <p class="card-text">Formulaire avec nouveau champ poids/volume</p>
                                    <a href="{{ route('client.create-loading') }}" class="btn btn-warning btn-test">
                                        <i class="fas fa-upload me-2"></i>Test Chargement
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card status-card h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-download fa-3x text-info mb-3"></i>
                                    <h5 class="card-title">Test Déchargement</h5>
                                    <p class="card-text">Formulaire avec nouveau champ poids/volume</p>
                                    <a href="{{ route('client.create-unloading') }}" class="btn btn-info btn-test">
                                        <i class="fas fa-download me-2"></i>Test Déchargement
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Informations de test -->
                    <div class="card status-card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-info-circle me-2"></i>Comptes de test
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="text-success">Client de test :</h6>
                                    <ul class="list-unstyled">
                                        <li><strong>Email :</strong> client@test.com</li>
                                        <li><strong>Mot de passe :</strong> password</li>
                                        <li><strong>Rôle :</strong> client</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-primary">Admin de test :</h6>
                                    <ul class="list-unstyled">
                                        <li><strong>Email :</strong> admin@test.com</li>
                                        <li><strong>Mot de passe :</strong> password</li>
                                        <li><strong>Rôle :</strong> admin</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Instructions de test -->
                    <div class="card status-card mt-4">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0">
                                <i class="fas fa-tasks me-2"></i>Instructions de test
                            </h5>
                        </div>
                        <div class="card-body">
                            <ol>
                                <li><strong>Connexion :</strong> Connectez-vous avec le compte client</li>
                                <li><strong>Nouveau champ :</strong> Vérifiez que le champ "Poids ou volume de la marchandise" apparaît dans les formulaires</li>
                                <li><strong>Soumission :</strong> Remplissez et soumettez une demande</li>
                                <li><strong>Vérification :</strong> Connectez-vous en admin pour voir le nouveau champ dans les vues d'administration</li>
                            </ol>
                        </div>
                    </div>

                    <!-- Retour à l'accueil -->
                    <div class="text-center mt-4">
                        <a href="{{ route('welcome') }}" class="btn btn-secondary btn-test">
                            <i class="fas fa-home me-2"></i>Retour à l'accueil
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Connexion Client - Port Autonome de Lomé</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .test-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
        }
        .status-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        .status-card:hover {
            transform: translateY(-5px);
        }
        .btn-test {
            border-radius: 25px;
            padding: 10px 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-test:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="test-container p-5">
                    <div class="text-center mb-5">
                        <h1 class="display-4 fw-bold text-primary mb-3">
                            <i class="fas fa-ship me-3"></i>Test Connexion Client
                        </h1>
                        <p class="lead text-muted">Vérification du système de gestion portuaire</p>
                    </div>

                    <!-- Test de connexion -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card status-card h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-user-check fa-3x text-success mb-3"></i>
                                    <h5 class="card-title">Test Connexion</h5>
                                    <p class="card-text">Vérifier l'authentification client</p>
                                    <a href="{{ route('login') }}" class="btn btn-success btn-test">
                                        <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card status-card h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-user-plus fa-3x text-primary mb-3"></i>
                                    <h5 class="card-title">Test Inscription</h5>
                                    <p class="card-text">Créer un nouveau compte client</p>
                                    <a href="{{ route('login') }}" class="btn btn-primary btn-test">
                                        <i class="fas fa-user-plus me-2"></i>S'inscrire
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Test des formulaires -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card status-card h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-upload fa-3x text-warning mb-3"></i>
                                    <h5 class="card-title">Test Chargement</h5>
                                    <p class="card-text">Formulaire avec nouveau champ poids/volume</p>
                                    <a href="{{ route('client.create-loading') }}" class="btn btn-warning btn-test">
                                        <i class="fas fa-upload me-2"></i>Test Chargement
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card status-card h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-download fa-3x text-info mb-3"></i>
                                    <h5 class="card-title">Test Déchargement</h5>
                                    <p class="card-text">Formulaire avec nouveau champ poids/volume</p>
                                    <a href="{{ route('client.create-unloading') }}" class="btn btn-info btn-test">
                                        <i class="fas fa-download me-2"></i>Test Déchargement
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Informations de test -->
                    <div class="card status-card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-info-circle me-2"></i>Comptes de test
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="text-success">Client de test :</h6>
                                    <ul class="list-unstyled">
                                        <li><strong>Email :</strong> client@test.com</li>
                                        <li><strong>Mot de passe :</strong> password</li>
                                        <li><strong>Rôle :</strong> client</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-primary">Admin de test :</h6>
                                    <ul class="list-unstyled">
                                        <li><strong>Email :</strong> admin@test.com</li>
                                        <li><strong>Mot de passe :</strong> password</li>
                                        <li><strong>Rôle :</strong> admin</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Instructions de test -->
                    <div class="card status-card mt-4">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0">
                                <i class="fas fa-tasks me-2"></i>Instructions de test
                            </h5>
                        </div>
                        <div class="card-body">
                            <ol>
                                <li><strong>Connexion :</strong> Connectez-vous avec le compte client</li>
                                <li><strong>Nouveau champ :</strong> Vérifiez que le champ "Poids ou volume de la marchandise" apparaît dans les formulaires</li>
                                <li><strong>Soumission :</strong> Remplissez et soumettez une demande</li>
                                <li><strong>Vérification :</strong> Connectez-vous en admin pour voir le nouveau champ dans les vues d'administration</li>
                            </ol>
                        </div>
                    </div>

                    <!-- Retour à l'accueil -->
                    <div class="text-center mt-4">
                        <a href="{{ route('welcome') }}" class="btn btn-secondary btn-test">
                            <i class="fas fa-home me-2"></i>Retour à l'accueil
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 
 
 
 
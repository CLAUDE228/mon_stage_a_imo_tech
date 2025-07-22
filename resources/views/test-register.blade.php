<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Inscription - Port Autonome de Lomé</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h3 class="mb-0">
                            <i class="fas fa-user-plus me-2"></i>Test d'Inscription
                        </h3>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Diagnostic du Formulaire d'Inscription</h5>
                        
                        <div class="alert alert-info">
                            <h6><i class="fas fa-info-circle me-2"></i>Instructions</h6>
                            <p class="mb-0">Remplissez ce formulaire pour tester l'inscription et diagnostiquer les problèmes.</p>
                        </div>

                        <form id="testRegisterForm" method="POST" action="/test-simple-register">
                            @csrf
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label fw-bold">
                                        <i class="fas fa-user me-2"></i>Nom complet
                                    </label>
                                    <input type="text" class="form-control" id="name" name="name" required
                                           placeholder="Votre nom complet" value="Test User">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="phone_number" class="form-label fw-bold">
                                        <i class="fas fa-phone me-2"></i>Numéro de téléphone
                                    </label>
                                    <input type="tel" class="form-control" id="phone_number" name="phone_number" required
                                           placeholder="+228 XX XX XX XX" value="+22812345678">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label fw-bold">
                                    <i class="fas fa-envelope me-2"></i>Adresse email
                                </label>
                                <input type="email" class="form-control" id="email" name="email" required
                                       placeholder="votre@email.com" value="test@example.com">
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="password" class="form-label fw-bold">
                                        <i class="fas fa-lock me-2"></i>Mot de passe
                                    </label>
                                    <input type="password" class="form-control" id="password" name="password" required
                                           placeholder="Mot de passe" value="password123">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="password_confirmation" class="form-label fw-bold">
                                        <i class="fas fa-lock me-2"></i>Confirmer le mot de passe
                                    </label>
                                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required
                                           placeholder="Confirmer le mot de passe" value="password123">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="role_id" class="form-label fw-bold">
                                    <i class="fas fa-user-tag me-2"></i>Type de compte
                                </label>
                                <select class="form-select" id="role_id" name="role_id" required>
                                    <option value="">Choisissez votre type de compte</option>
                                    <option value="6" selected>Client</option>
                                </select>
                            </div>

                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-user-plus me-2"></i>Tester l'inscription
                                </button>
                            </div>
                        </form>

                        <div id="result" class="mt-4" style="display: none;">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0">Résultat du Test</h6>
                                </div>
                                <div class="card-body">
                                    <pre id="resultContent"></pre>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <h5 class="card-title">Test des Routes d'Inscription</h5>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card border-success">
                                    <div class="card-body text-center">
                                        <h6 class="card-title text-success">
                                            <i class="fas fa-user-plus me-2"></i>Page d'Inscription
                                        </h6>
                                        <p class="card-text">Test de la page d'inscription</p>
                                        <a href="{{ route('register') }}" class="btn btn-success" target="_blank">
                                            <i class="fas fa-external-link-alt me-2"></i>Aller à /register
                                        </a>
                                        <div class="mt-2">
                                            <small class="text-muted">URL: {{ route('register') }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="card border-warning">
                                    <div class="card-body text-center">
                                        <h6 class="card-title text-warning">
                                            <i class="fas fa-cogs me-2"></i>Route POST
                                        </h6>
                                        <p class="card-text">Route de traitement</p>
                                        <code class="d-block p-2 bg-light">{{ route('register.post') }}</code>
                                        <div class="mt-2">
                                            <small class="text-muted">Méthode: POST</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-4">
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
    <script>
        document.getElementById('testRegisterForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('/test-register', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                }
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('result').style.display = 'block';
                document.getElementById('resultContent').textContent = JSON.stringify(data, null, 2);
            })
            .catch(error => {
                document.getElementById('result').style.display = 'block';
                document.getElementById('resultContent').textContent = 'Erreur: ' + error.message;
            });
        });
    </script>
</body>
</html> 
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Inscription - Port Autonome de Lomé</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h3 class="mb-0">
                            <i class="fas fa-user-plus me-2"></i>Test d'Inscription
                        </h3>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Diagnostic du Formulaire d'Inscription</h5>
                        
                        <div class="alert alert-info">
                            <h6><i class="fas fa-info-circle me-2"></i>Instructions</h6>
                            <p class="mb-0">Remplissez ce formulaire pour tester l'inscription et diagnostiquer les problèmes.</p>
                        </div>

                        <form id="testRegisterForm" method="POST" action="/test-simple-register">
                            @csrf
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label fw-bold">
                                        <i class="fas fa-user me-2"></i>Nom complet
                                    </label>
                                    <input type="text" class="form-control" id="name" name="name" required
                                           placeholder="Votre nom complet" value="Test User">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="phone_number" class="form-label fw-bold">
                                        <i class="fas fa-phone me-2"></i>Numéro de téléphone
                                    </label>
                                    <input type="tel" class="form-control" id="phone_number" name="phone_number" required
                                           placeholder="+228 XX XX XX XX" value="+22812345678">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label fw-bold">
                                    <i class="fas fa-envelope me-2"></i>Adresse email
                                </label>
                                <input type="email" class="form-control" id="email" name="email" required
                                       placeholder="votre@email.com" value="test@example.com">
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="password" class="form-label fw-bold">
                                        <i class="fas fa-lock me-2"></i>Mot de passe
                                    </label>
                                    <input type="password" class="form-control" id="password" name="password" required
                                           placeholder="Mot de passe" value="password123">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="password_confirmation" class="form-label fw-bold">
                                        <i class="fas fa-lock me-2"></i>Confirmer le mot de passe
                                    </label>
                                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required
                                           placeholder="Confirmer le mot de passe" value="password123">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="role_id" class="form-label fw-bold">
                                    <i class="fas fa-user-tag me-2"></i>Type de compte
                                </label>
                                <select class="form-select" id="role_id" name="role_id" required>
                                    <option value="">Choisissez votre type de compte</option>
                                    <option value="6" selected>Client</option>
                                </select>
                            </div>

                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-user-plus me-2"></i>Tester l'inscription
                                </button>
                            </div>
                        </form>

                        <div id="result" class="mt-4" style="display: none;">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0">Résultat du Test</h6>
                                </div>
                                <div class="card-body">
                                    <pre id="resultContent"></pre>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <h5 class="card-title">Test des Routes d'Inscription</h5>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card border-success">
                                    <div class="card-body text-center">
                                        <h6 class="card-title text-success">
                                            <i class="fas fa-user-plus me-2"></i>Page d'Inscription
                                        </h6>
                                        <p class="card-text">Test de la page d'inscription</p>
                                        <a href="{{ route('register') }}" class="btn btn-success" target="_blank">
                                            <i class="fas fa-external-link-alt me-2"></i>Aller à /register
                                        </a>
                                        <div class="mt-2">
                                            <small class="text-muted">URL: {{ route('register') }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="card border-warning">
                                    <div class="card-body text-center">
                                        <h6 class="card-title text-warning">
                                            <i class="fas fa-cogs me-2"></i>Route POST
                                        </h6>
                                        <p class="card-text">Route de traitement</p>
                                        <code class="d-block p-2 bg-light">{{ route('register.post') }}</code>
                                        <div class="mt-2">
                                            <small class="text-muted">Méthode: POST</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-4">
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
    <script>
        document.getElementById('testRegisterForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('/test-register', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                }
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('result').style.display = 'block';
                document.getElementById('resultContent').textContent = JSON.stringify(data, null, 2);
            })
            .catch(error => {
                document.getElementById('result').style.display = 'block';
                document.getElementById('resultContent').textContent = 'Erreur: ' + error.message;
            });
        });
    </script>
</body>
</html> 
 
 
 
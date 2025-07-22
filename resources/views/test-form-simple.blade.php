<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Formulaire Simple</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h3 class="mb-0">Test Formulaire Simple</h3>
                    </div>
                    <div class="card-body">
                        <div id="alert-container"></div>
                        
                        <form id="testForm">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="driver_name" class="form-label">Nom du chauffeur *</label>
                                    <input type="text" class="form-control" id="driver_name" name="driver_name" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="truck_registration" class="form-label">Immatriculation *</label>
                                    <input type="text" class="form-control" id="truck_registration" name="truck_registration" required>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="cargo_type" class="form-label">Nature marchandise *</label>
                                    <input type="text" class="form-control" id="cargo_type" name="cargo_type" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="cargo_weight_volume" class="form-label">Poids/Volume</label>
                                    <input type="text" class="form-control" id="cargo_weight_volume" name="cargo_weight_volume">
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="operation_date" class="form-label">Date opération *</label>
                                    <input type="date" class="form-control" id="operation_date" name="operation_date" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="operation_time" class="form-label">Heure opération *</label>
                                    <input type="time" class="form-control" id="operation_time" name="operation_time" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="type" class="form-label">Type d'opération *</label>
                                <select class="form-control" id="type" name="type" required>
                                    <option value="">Sélectionner...</option>
                                    <option value="chargement">Chargement</option>
                                    <option value="dechargement">Déchargement</option>
                                </select>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg" id="submitBtn">
                                    <i class="fas fa-paper-plane me-2"></i>Soumettre
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('testForm');
            const submitBtn = document.getElementById('submitBtn');
            const alertContainer = document.getElementById('alert-container');
            
            // Définir la date minimale à aujourd'hui
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('operation_date').setAttribute('min', today);
            
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Désactiver le bouton
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Soumission...';
                
                // Récupérer les données du formulaire
                const formData = new FormData(form);
                
                // Envoyer la requête
                fetch('/test-form-submit', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(Object.fromEntries(formData))
                })
                .then(response => response.json())
                .then(data => {
                    // Afficher le résultat
                    const alertClass = data.success ? 'alert-success' : 'alert-danger';
                    const icon = data.success ? 'fa-check-circle' : 'fa-exclamation-triangle';
                    
                    alertContainer.innerHTML = `
                        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                            <i class="fas ${icon} me-2"></i>
                            <strong>${data.success ? 'Succès !' : 'Erreur !'}</strong> ${data.message}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    `;
                    
                    if (data.success) {
                        form.reset();
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alertContainer.innerHTML = `
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Erreur !</strong> Erreur de connexion au serveur.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    `;
                })
                .finally(() => {
                    // Réactiver le bouton
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Soumettre';
                });
            });
        });
    </script>
</body>
</html> 
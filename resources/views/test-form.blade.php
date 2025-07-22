<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Formulaire - Port Autonome de Lomé</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .test-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="test-card">
                    <div class="text-center mb-4">
                        <h1 class="text-primary">🧪 Test Formulaire</h1>
                        <p class="text-muted">Diagnostic du problème de soumission</p>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success">
                            <strong>✅ Succès!</strong> {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">
                            <strong>❌ Erreur!</strong> {{ session('error') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <strong>❌ Erreurs de validation:</strong>
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="mb-4">
                        <h5>📊 Informations de Debug:</h5>
                        <ul>
                            <li><strong>Route:</strong> {{ route('client.store-request') }}</li>
                            <li><strong>Méthode:</strong> POST</li>
                            <li><strong>CSRF Token:</strong> {{ csrf_token() }}</li>
                            <li><strong>Utilisateur connecté:</strong> {{ auth()->check() ? auth()->user()->name : 'Non connecté' }}</li>
                        </ul>
                    </div>

                    <form method="POST" action="{{ route('client.store-request') }}" enctype="multipart/form-data" id="testForm">
                        @csrf
                        <input type="hidden" name="type" value="chargement">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="driver_name" class="form-label">Nom du chauffeur *</label>
                                <input type="text" class="form-control" id="driver_name" name="driver_name" 
                                       value="{{ old('driver_name', 'Test Driver') }}" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="truck_registration" class="form-label">Immatriculation *</label>
                                <input type="text" class="form-control" id="truck_registration" name="truck_registration" 
                                       value="{{ old('truck_registration', 'TG-TEST-123') }}" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="cargo_type" class="form-label">Nature marchandise *</label>
                                <input type="text" class="form-control" id="cargo_type" name="cargo_type" 
                                       value="{{ old('cargo_type', 'Test Cargo') }}" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="cargo_weight_volume" class="form-label">Poids/Volume</label>
                                <input type="text" class="form-control" id="cargo_weight_volume" name="cargo_weight_volume" 
                                       value="{{ old('cargo_weight_volume', '20 tonnes') }}">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="operation_date" class="form-label">Date opération *</label>
                                <input type="date" class="form-control" id="operation_date" name="operation_date" 
                                       value="{{ old('operation_date', date('Y-m-d', strtotime('+1 day'))) }}" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="operation_time" class="form-label">Heure opération *</label>
                                <input type="time" class="form-control" id="operation_time" name="operation_time" 
                                       value="{{ old('operation_time', '10:00') }}" required>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-paper-plane me-2"></i>Soumettre Test
                            </button>
                            <button type="button" class="btn btn-secondary" onclick="testFormData()">
                                <i class="fas fa-bug me-2"></i>Debug Formulaire
                            </button>
                        </div>
                    </form>

                    <div class="mt-4">
                        <h5>🔍 Logs de Debug:</h5>
                        <div id="debugOutput" class="bg-light p-3 rounded" style="font-family: monospace; font-size: 12px;">
                            Cliquez sur "Debug Formulaire" pour voir les données...
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function testFormData() {
            const form = document.getElementById('testForm');
            const formData = new FormData(form);
            const debugOutput = document.getElementById('debugOutput');
            
            let output = '=== DONNÉES DU FORMULAIRE ===\n';
            for (let [key, value] of formData.entries()) {
                output += `${key}: ${value}\n`;
            }
            output += '\n=== INFORMATIONS AJAX ===\n';
            output += `URL: ${form.action}\n`;
            output += `Méthode: ${form.method}\n`;
            output += `CSRF Token: ${document.querySelector('input[name="_token"]').value}\n`;
            
            debugOutput.textContent = output;
        }

        // Test de soumission AJAX
        document.getElementById('testForm').addEventListener('submit', function(e) {
            console.log('Formulaire soumis!');
            console.log('Action:', this.action);
            console.log('Méthode:', this.method);
            
            const formData = new FormData(this);
            for (let [key, value] of formData.entries()) {
                console.log(`${key}: ${value}`);
            }
        });
    </script>
</body>
</html> 
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Formulaire - Port Autonome de Lomé</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .test-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="test-card">
                    <div class="text-center mb-4">
                        <h1 class="text-primary">🧪 Test Formulaire</h1>
                        <p class="text-muted">Diagnostic du problème de soumission</p>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success">
                            <strong>✅ Succès!</strong> {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">
                            <strong>❌ Erreur!</strong> {{ session('error') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <strong>❌ Erreurs de validation:</strong>
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="mb-4">
                        <h5>📊 Informations de Debug:</h5>
                        <ul>
                            <li><strong>Route:</strong> {{ route('client.store-request') }}</li>
                            <li><strong>Méthode:</strong> POST</li>
                            <li><strong>CSRF Token:</strong> {{ csrf_token() }}</li>
                            <li><strong>Utilisateur connecté:</strong> {{ auth()->check() ? auth()->user()->name : 'Non connecté' }}</li>
                        </ul>
                    </div>

                    <form method="POST" action="{{ route('client.store-request') }}" enctype="multipart/form-data" id="testForm">
                        @csrf
                        <input type="hidden" name="type" value="chargement">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="driver_name" class="form-label">Nom du chauffeur *</label>
                                <input type="text" class="form-control" id="driver_name" name="driver_name" 
                                       value="{{ old('driver_name', 'Test Driver') }}" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="truck_registration" class="form-label">Immatriculation *</label>
                                <input type="text" class="form-control" id="truck_registration" name="truck_registration" 
                                       value="{{ old('truck_registration', 'TG-TEST-123') }}" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="cargo_type" class="form-label">Nature marchandise *</label>
                                <input type="text" class="form-control" id="cargo_type" name="cargo_type" 
                                       value="{{ old('cargo_type', 'Test Cargo') }}" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="cargo_weight_volume" class="form-label">Poids/Volume</label>
                                <input type="text" class="form-control" id="cargo_weight_volume" name="cargo_weight_volume" 
                                       value="{{ old('cargo_weight_volume', '20 tonnes') }}">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="operation_date" class="form-label">Date opération *</label>
                                <input type="date" class="form-control" id="operation_date" name="operation_date" 
                                       value="{{ old('operation_date', date('Y-m-d', strtotime('+1 day'))) }}" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="operation_time" class="form-label">Heure opération *</label>
                                <input type="time" class="form-control" id="operation_time" name="operation_time" 
                                       value="{{ old('operation_time', '10:00') }}" required>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-paper-plane me-2"></i>Soumettre Test
                            </button>
                            <button type="button" class="btn btn-secondary" onclick="testFormData()">
                                <i class="fas fa-bug me-2"></i>Debug Formulaire
                            </button>
                        </div>
                    </form>

                    <div class="mt-4">
                        <h5>🔍 Logs de Debug:</h5>
                        <div id="debugOutput" class="bg-light p-3 rounded" style="font-family: monospace; font-size: 12px;">
                            Cliquez sur "Debug Formulaire" pour voir les données...
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function testFormData() {
            const form = document.getElementById('testForm');
            const formData = new FormData(form);
            const debugOutput = document.getElementById('debugOutput');
            
            let output = '=== DONNÉES DU FORMULAIRE ===\n';
            for (let [key, value] of formData.entries()) {
                output += `${key}: ${value}\n`;
            }
            output += '\n=== INFORMATIONS AJAX ===\n';
            output += `URL: ${form.action}\n`;
            output += `Méthode: ${form.method}\n`;
            output += `CSRF Token: ${document.querySelector('input[name="_token"]').value}\n`;
            
            debugOutput.textContent = output;
        }

        // Test de soumission AJAX
        document.getElementById('testForm').addEventListener('submit', function(e) {
            console.log('Formulaire soumis!');
            console.log('Action:', this.action);
            console.log('Méthode:', this.method);
            
            const formData = new FormData(this);
            for (let [key, value] of formData.entries()) {
                console.log(`${key}: ${value}`);
            }
        });
    </script>
</body>
</html> 
 
 
 
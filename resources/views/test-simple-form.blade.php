<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Simple - Port Autonome de Lomé</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f0f0f0; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .alert { padding: 10px; margin: 10px 0; border-radius: 4px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .debug { background: #f8f9fa; padding: 10px; border-radius: 4px; font-family: monospace; font-size: 12px; margin: 10px 0; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧪 Test Formulaire Simple</h1>
        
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

        <div class="debug">
            <strong>Debug Info:</strong><br>
            Route: {{ route('client.store-request') }}<br>
            User: {{ auth()->check() ? auth()->user()->name : 'Non connecté' }}<br>
            CSRF: {{ csrf_token() }}<br>
            Method: POST
        </div>

        <form method="POST" action="{{ route('client.store-request') }}" id="simpleForm">
            @csrf
            <input type="hidden" name="type" value="chargement">
            
            <div class="form-group">
                <label for="driver_name">Nom du chauffeur *</label>
                <input type="text" id="driver_name" name="driver_name" value="Test Driver" required>
            </div>
            
            <div class="form-group">
                <label for="truck_registration">Immatriculation *</label>
                <input type="text" id="truck_registration" name="truck_registration" value="TG-TEST-123" required>
            </div>
            
            <div class="form-group">
                <label for="cargo_type">Nature marchandise *</label>
                <input type="text" id="cargo_type" name="cargo_type" value="Test Cargo" required>
            </div>
            
            <div class="form-group">
                <label for="operation_date">Date opération *</label>
                <input type="date" id="operation_date" name="operation_date" value="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
            </div>
            
            <div class="form-group">
                <label for="operation_time">Heure opération *</label>
                <input type="time" id="operation_time" name="operation_time" value="10:00" required>
            </div>
            
            <button type="submit">🚀 Soumettre Test</button>
        </form>

        <div class="debug" id="formData">
            <strong>Données du formulaire:</strong><br>
            Cliquez sur le bouton pour voir les données...
        </div>
    </div>

    <script>
        document.getElementById('simpleForm').addEventListener('submit', function(e) {
            console.log('=== FORMULAIRE SOUMIS ===');
            console.log('Action:', this.action);
            console.log('Method:', this.method);
            
            const formData = new FormData(this);
            let output = '=== DONNÉES DU FORMULAIRE ===\n';
            for (let [key, value] of formData.entries()) {
                console.log(key + ':', value);
                output += key + ': ' + value + '\n';
            }
            
            document.getElementById('formData').textContent = output;
            
            // Ne pas empêcher la soumission normale
            // e.preventDefault();
        });
    </script>
</body>
</html> 
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Simple - Port Autonome de Lomé</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f0f0f0; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .alert { padding: 10px; margin: 10px 0; border-radius: 4px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .debug { background: #f8f9fa; padding: 10px; border-radius: 4px; font-family: monospace; font-size: 12px; margin: 10px 0; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧪 Test Formulaire Simple</h1>
        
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

        <div class="debug">
            <strong>Debug Info:</strong><br>
            Route: {{ route('client.store-request') }}<br>
            User: {{ auth()->check() ? auth()->user()->name : 'Non connecté' }}<br>
            CSRF: {{ csrf_token() }}<br>
            Method: POST
        </div>

        <form method="POST" action="{{ route('client.store-request') }}" id="simpleForm">
            @csrf
            <input type="hidden" name="type" value="chargement">
            
            <div class="form-group">
                <label for="driver_name">Nom du chauffeur *</label>
                <input type="text" id="driver_name" name="driver_name" value="Test Driver" required>
            </div>
            
            <div class="form-group">
                <label for="truck_registration">Immatriculation *</label>
                <input type="text" id="truck_registration" name="truck_registration" value="TG-TEST-123" required>
            </div>
            
            <div class="form-group">
                <label for="cargo_type">Nature marchandise *</label>
                <input type="text" id="cargo_type" name="cargo_type" value="Test Cargo" required>
            </div>
            
            <div class="form-group">
                <label for="operation_date">Date opération *</label>
                <input type="date" id="operation_date" name="operation_date" value="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
            </div>
            
            <div class="form-group">
                <label for="operation_time">Heure opération *</label>
                <input type="time" id="operation_time" name="operation_time" value="10:00" required>
            </div>
            
            <button type="submit">🚀 Soumettre Test</button>
        </form>

        <div class="debug" id="formData">
            <strong>Données du formulaire:</strong><br>
            Cliquez sur le bouton pour voir les données...
        </div>
    </div>

    <script>
        document.getElementById('simpleForm').addEventListener('submit', function(e) {
            console.log('=== FORMULAIRE SOUMIS ===');
            console.log('Action:', this.action);
            console.log('Method:', this.method);
            
            const formData = new FormData(this);
            let output = '=== DONNÉES DU FORMULAIRE ===\n';
            for (let [key, value] of formData.entries()) {
                console.log(key + ':', value);
                output += key + ': ' + value + '\n';
            }
            
            document.getElementById('formData').textContent = output;
            
            // Ne pas empêcher la soumission normale
            // e.preventDefault();
        });
    </script>
</body>
</html> 
 
 
 
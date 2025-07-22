<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Direct - Port Autonome de Lomé</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f0f0f0; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; margin: 5px; }
        button:hover { background: #0056b3; }
        .alert { padding: 10px; margin: 10px 0; border-radius: 4px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .debug { background: #f8f9fa; padding: 10px; border-radius: 4px; font-family: monospace; font-size: 12px; margin: 10px 0; }
        .result { background: #e9ecef; padding: 10px; border-radius: 4px; margin: 10px 0; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧪 Test Direct</h1>
        
        <div class="debug">
            <strong>Debug Info:</strong><br>
            Route Test: {{ route('test.store.request') }}<br>
            Route Original: {{ route('client.store-request') }}<br>
            User: {{ auth()->check() ? auth()->user()->name : 'Non connecté' }}<br>
            CSRF: {{ csrf_token() }}
        </div>

        <h3>Test 1: Route Original (avec middleware)</h3>
        <form method="POST" action="{{ route('client.store-request') }}" id="originalForm">
            @csrf
            <input type="hidden" name="type" value="chargement">
            <input type="hidden" name="driver_name" value="Test Driver">
            <input type="hidden" name="truck_registration" value="TG-TEST-123">
            <input type="hidden" name="cargo_type" value="Test Cargo">
            <input type="hidden" name="operation_date" value="{{ date('Y-m-d', strtotime('+1 day')) }}">
            <input type="hidden" name="operation_time" value="10:00">
            <button type="submit">🚀 Test Route Original</button>
        </form>

        <h3>Test 2: Route Directe (sans middleware)</h3>
        <form method="POST" action="{{ route('test.store.request') }}" id="directForm">
            @csrf
            <input type="hidden" name="type" value="chargement">
            <input type="hidden" name="driver_name" value="Test Driver">
            <input type="hidden" name="truck_registration" value="TG-TEST-123">
            <input type="hidden" name="cargo_type" value="Test Cargo">
            <input type="hidden" name="operation_date" value="{{ date('Y-m-d', strtotime('+1 day')) }}">
            <input type="hidden" name="operation_time" value="10:00">
            <button type="submit">🚀 Test Route Directe</button>
        </form>

        <div class="result" id="result">
            <strong>Résultat:</strong><br>
            Cliquez sur un bouton pour voir le résultat...
        </div>
    </div>

    <script>
        // Test route originale
        document.getElementById('originalForm').addEventListener('submit', function(e) {
            console.log('=== TEST ROUTE ORIGINALE ===');
            console.log('Action:', this.action);
            
            const formData = new FormData(this);
            for (let [key, value] of formData.entries()) {
                console.log(key + ':', value);
            }
        });

        // Test route directe
        document.getElementById('directForm').addEventListener('submit', function(e) {
            e.preventDefault();
            console.log('=== TEST ROUTE DIRECTE ===');
            console.log('Action:', this.action);
            
            const formData = new FormData(this);
            const data = {};
            for (let [key, value] of formData.entries()) {
                data[key] = value;
                console.log(key + ':', value);
            }
            
            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                }
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('result').innerHTML = 
                    '<strong>✅ Réponse Route Directe:</strong><br>' + 
                    JSON.stringify(data, null, 2);
            })
            .catch(error => {
                document.getElementById('result').innerHTML = 
                    '<strong>❌ Erreur Route Directe:</strong><br>' + 
                    error.message;
            });
        });
    </script>
</body>
</html> 
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Direct - Port Autonome de Lomé</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f0f0f0; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; margin: 5px; }
        button:hover { background: #0056b3; }
        .alert { padding: 10px; margin: 10px 0; border-radius: 4px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .debug { background: #f8f9fa; padding: 10px; border-radius: 4px; font-family: monospace; font-size: 12px; margin: 10px 0; }
        .result { background: #e9ecef; padding: 10px; border-radius: 4px; margin: 10px 0; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧪 Test Direct</h1>
        
        <div class="debug">
            <strong>Debug Info:</strong><br>
            Route Test: {{ route('test.store.request') }}<br>
            Route Original: {{ route('client.store-request') }}<br>
            User: {{ auth()->check() ? auth()->user()->name : 'Non connecté' }}<br>
            CSRF: {{ csrf_token() }}
        </div>

        <h3>Test 1: Route Original (avec middleware)</h3>
        <form method="POST" action="{{ route('client.store-request') }}" id="originalForm">
            @csrf
            <input type="hidden" name="type" value="chargement">
            <input type="hidden" name="driver_name" value="Test Driver">
            <input type="hidden" name="truck_registration" value="TG-TEST-123">
            <input type="hidden" name="cargo_type" value="Test Cargo">
            <input type="hidden" name="operation_date" value="{{ date('Y-m-d', strtotime('+1 day')) }}">
            <input type="hidden" name="operation_time" value="10:00">
            <button type="submit">🚀 Test Route Original</button>
        </form>

        <h3>Test 2: Route Directe (sans middleware)</h3>
        <form method="POST" action="{{ route('test.store.request') }}" id="directForm">
            @csrf
            <input type="hidden" name="type" value="chargement">
            <input type="hidden" name="driver_name" value="Test Driver">
            <input type="hidden" name="truck_registration" value="TG-TEST-123">
            <input type="hidden" name="cargo_type" value="Test Cargo">
            <input type="hidden" name="operation_date" value="{{ date('Y-m-d', strtotime('+1 day')) }}">
            <input type="hidden" name="operation_time" value="10:00">
            <button type="submit">🚀 Test Route Directe</button>
        </form>

        <div class="result" id="result">
            <strong>Résultat:</strong><br>
            Cliquez sur un bouton pour voir le résultat...
        </div>
    </div>

    <script>
        // Test route originale
        document.getElementById('originalForm').addEventListener('submit', function(e) {
            console.log('=== TEST ROUTE ORIGINALE ===');
            console.log('Action:', this.action);
            
            const formData = new FormData(this);
            for (let [key, value] of formData.entries()) {
                console.log(key + ':', value);
            }
        });

        // Test route directe
        document.getElementById('directForm').addEventListener('submit', function(e) {
            e.preventDefault();
            console.log('=== TEST ROUTE DIRECTE ===');
            console.log('Action:', this.action);
            
            const formData = new FormData(this);
            const data = {};
            for (let [key, value] of formData.entries()) {
                data[key] = value;
                console.log(key + ':', value);
            }
            
            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                }
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('result').innerHTML = 
                    '<strong>✅ Réponse Route Directe:</strong><br>' + 
                    JSON.stringify(data, null, 2);
            })
            .catch(error => {
                document.getElementById('result').innerHTML = 
                    '<strong>❌ Erreur Route Directe:</strong><br>' + 
                    error.message;
            });
        });
    </script>
</body>
</html> 
 
 
 
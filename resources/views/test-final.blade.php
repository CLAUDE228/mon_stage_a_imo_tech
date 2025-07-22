<!DOCTYPE html>
<html>
<head>
    <title>Test Final - Diagnostic Complet</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; }
        .test-section { margin: 20px 0; padding: 15px; border: 1px solid #ddd; border-radius: 5px; }
        .result { background: #f8f9fa; padding: 10px; margin: 10px 0; border-radius: 4px; font-family: monospace; font-size: 12px; }
        .success { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }
        button { background: #007bff; color: white; padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer; margin: 5px; }
        button:hover { background: #0056b3; }
        .status { display: inline-block; width: 10px; height: 10px; border-radius: 50%; margin-right: 5px; }
        .status-success { background: #28a745; }
        .status-error { background: #dc3545; }
        .status-warning { background: #ffc107; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Test Final - Diagnostic Complet</h1>
        
        <div class="test-section">
            <h3><span class="status status-warning"></span>Informations Système</h3>
            <div class="result">
                <strong>Utilisateur:</strong> {{ auth()->check() ? auth()->user()->name . ' (' . auth()->user()->email . ')' : 'Non connecté' }}<br>
                <strong>Rôle:</strong> {{ auth()->check() ? auth()->user()->role : 'N/A' }}<br>
                <strong>Session ID:</strong> {{ session()->getId() }}<br>
                <strong>CSRF Token:</strong> {{ csrf_token() }}
            </div>
        </div>

        <div class="test-section">
            <h3><span class="status status-warning"></span>Test 1: Route Simple (sans middleware)</h3>
            <form method="POST" action="{{ route('test.store.request') }}" id="test1">
                @csrf
                <input type="hidden" name="test_field" value="test_value_1">
                <button type="submit">🚀 Test Route Simple</button>
            </form>
            <div class="result" id="result1">En attente...</div>
        </div>

        <div class="test-section">
            <h3><span class="status status-warning"></span>Test 2: Route Client (avec middleware)</h3>
            <form method="POST" action="{{ route('client.store-request') }}" id="test2">
                @csrf
                <input type="hidden" name="type" value="chargement">
                <input type="hidden" name="driver_name" value="Test Driver">
                <input type="hidden" name="truck_registration" value="TG-TEST-123">
                <input type="hidden" name="cargo_type" value="Test Cargo">
                <input type="hidden" name="operation_date" value="{{ date('Y-m-d', strtotime('+1 day')) }}">
                <input type="hidden" name="operation_time" value="10:00">
                <button type="submit">🚀 Test Route Client</button>
            </form>
            <div class="result" id="result2">En attente...</div>
        </div>

        <div class="test-section">
            <h3><span class="status status-warning"></span>Test 3: Route Test sans Middleware</h3>
            <form method="POST" action="{{ route('test.store.request.no.middleware') }}" id="test3">
                @csrf
                <input type="hidden" name="type" value="chargement">
                <input type="hidden" name="driver_name" value="Test Driver">
                <input type="hidden" name="truck_registration" value="TG-TEST-123">
                <input type="hidden" name="cargo_type" value="Test Cargo">
                <input type="hidden" name="operation_date" value="{{ date('Y-m-d', strtotime('+1 day')) }}">
                <input type="hidden" name="operation_time" value="10:00">
                <button type="submit">🚀 Test Sans Middleware</button>
            </form>
            <div class="result" id="result3">En attente...</div>
        </div>

        <div class="test-section">
            <h3><span class="status status-warning"></span>Test 4: Fetch AJAX</h3>
            <button onclick="testFetch()">🚀 Test Fetch AJAX</button>
            <div class="result" id="result4">En attente...</div>
        </div>

        <div class="test-section">
            <h3><span class="status status-warning"></span>Logs de Debug</h3>
            <button onclick="checkLogs()">📋 Vérifier Logs</button>
            <div class="result" id="logs">Cliquez pour vérifier les logs...</div>
        </div>
    </div>

    <script>
        // Test 1: Route Simple
        document.getElementById('test1').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            fetch(this.action, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('result1').innerHTML = 
                    '<span class="status status-success"></span>✅ Succès: ' + JSON.stringify(data);
                document.getElementById('result1').className = 'result success';
            })
            .catch(error => {
                document.getElementById('result1').innerHTML = 
                    '<span class="status status-error"></span>❌ Erreur: ' + error.message;
                document.getElementById('result1').className = 'result error';
            });
        });

        // Test 2: Route Client
        document.getElementById('test2').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            fetch(this.action, {
                method: 'POST',
                body: formData
            })
            .then(response => {
                if (response.redirected) {
                    document.getElementById('result2').innerHTML = 
                        '<span class="status status-warning"></span>⚠️ Redirection détectée';
                    document.getElementById('result2').className = 'result';
                } else {
                    return response.text();
                }
            })
            .then(data => {
                if (data) {
                    document.getElementById('result2').innerHTML = 
                        '<span class="status status-success"></span>✅ Réponse: ' + data.substring(0, 200);
                    document.getElementById('result2').className = 'result success';
                }
            })
            .catch(error => {
                document.getElementById('result2').innerHTML = 
                    '<span class="status status-error"></span>❌ Erreur: ' + error.message;
                document.getElementById('result2').className = 'result error';
            });
        });

        // Test 3: Route Test sans Middleware
        document.getElementById('test3').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            fetch(this.action, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('result3').innerHTML = 
                    '<span class="status status-success"></span>✅ Succès: ' + JSON.stringify(data);
                document.getElementById('result3').className = 'result success';
            })
            .catch(error => {
                document.getElementById('result3').innerHTML = 
                    '<span class="status status-error"></span>❌ Erreur: ' + error.message;
                document.getElementById('result3').className = 'result error';
            });
        });

        // Test 4: Fetch AJAX
        function testFetch() {
            const formData = new FormData();
            formData.append('type', 'chargement');
            formData.append('driver_name', 'Test Driver');
            formData.append('truck_registration', 'TG-TEST-123');
            formData.append('cargo_type', 'Test Cargo');
            formData.append('operation_date', '{{ date("Y-m-d", strtotime("+1 day")) }}');
            formData.append('operation_time', '10:00');
            formData.append('_token', '{{ csrf_token() }}');
            
            fetch('{{ route("test.store.request.no.middleware") }}', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('result4').innerHTML = 
                    '<span class="status status-success"></span>✅ Fetch réussi: ' + JSON.stringify(data);
                document.getElementById('result4').className = 'result success';
            })
            .catch(error => {
                document.getElementById('result4').innerHTML = 
                    '<span class="status status-error"></span>❌ Fetch échoué: ' + error.message;
                document.getElementById('result4').className = 'result error';
            });
        }

        // Vérifier les logs
        function checkLogs() {
            document.getElementById('logs').innerHTML = 'Vérification des logs...';
            
            fetch('/check-logs', {
                method: 'GET'
            })
            .then(response => response.text())
            .then(data => {
                document.getElementById('logs').innerHTML = data;
            })
            .catch(error => {
                document.getElementById('logs').innerHTML = 'Erreur lors de la vérification des logs: ' + error.message;
            });
        }

        console.log('Page de test chargée');
        console.log('Routes disponibles:');
        console.log('- Test simple:', '{{ route("test.store.request") }}');
        console.log('- Test client:', '{{ route("client.store-request") }}');
        console.log('- Test sans middleware:', '{{ route("test.store.request.no.middleware") }}');
    </script>
</body>
</html> 
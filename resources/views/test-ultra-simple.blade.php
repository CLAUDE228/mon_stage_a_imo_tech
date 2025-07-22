<!DOCTYPE html>
<html>
<head>
    <title>Test Ultra Simple</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .test { margin: 20px 0; padding: 10px; border: 1px solid #ccc; }
        .result { background: #f0f0f0; padding: 10px; margin: 10px 0; }
    </style>
</head>
<body>
    <h1>🧪 Test Ultra Simple</h1>
    
    <div class="test">
        <h3>Test 1: Formulaire HTML basique</h3>
        <form method="POST" action="{{ route('test.store.request') }}">
            @csrf
            <input type="text" name="test_field" value="test_value">
            <button type="submit">Soumettre Test 1</button>
        </form>
    </div>

    <div class="test">
        <h3>Test 2: Formulaire avec JavaScript</h3>
        <form method="POST" action="{{ route('test.store.request') }}" id="form2">
            @csrf
            <input type="text" name="test_field" value="test_value_js">
            <button type="submit">Soumettre Test 2</button>
        </form>
    </div>

    <div class="test">
        <h3>Test 3: Bouton simple avec fetch</h3>
        <button onclick="testFetch()">Test Fetch</button>
    </div>

    <div class="result" id="result">
        Résultat: Cliquez sur un bouton...
    </div>

    <script>
        // Test 2
        document.getElementById('form2').addEventListener('submit', function(e) {
            console.log('Form 2 soumis');
            alert('Form 2 soumis!');
        });

        // Test 3
        function testFetch() {
            console.log('Test fetch démarré');
            
            const formData = new FormData();
            formData.append('test_field', 'fetch_test');
            formData.append('_token', '{{ csrf_token() }}');
            
            fetch('{{ route("test.store.request") }}', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                console.log('Response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data);
                document.getElementById('result').innerHTML = 
                    '<strong>✅ Fetch réussi:</strong><br>' + JSON.stringify(data, null, 2);
            })
            .catch(error => {
                console.error('Fetch error:', error);
                document.getElementById('result').innerHTML = 
                    '<strong>❌ Fetch échoué:</strong><br>' + error.message;
            });
        }

        // Test global
        console.log('Page chargée');
        console.log('Route:', '{{ route("test.store.request") }}');
        console.log('CSRF:', '{{ csrf_token() }}');
    </script>
</body>
</html> 
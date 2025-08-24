<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Carte Simple</title>
    
    <!-- CSS Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    
    <style>
        body {
            margin: 0;
            padding: 20px;
            font-family: Arial, sans-serif;
        }
        
        #map {
            height: 500px;
            width: 100%;
            border: 2px solid #ccc;
            border-radius: 10px;
        }
        
        .info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
        }
    </style>
</head>
<body>

    <h1>🗺️ Test Carte Simple - Zone d'Adakpamé</h1>
    
    <div class="info">
        <h3>Informations de test :</h3>
        <ul>
            <li><strong>Centre :</strong> Zone d'Adakpamé, Togo (6.1725, 1.2314)</li>
            <li><strong>Zoom :</strong> 14</li>
            <li><strong>Source :</strong> OpenStreetMap</li>
        </ul>
    </div>

    <!-- Conteneur pour la carte -->
    <div id="map"></div>

    <!-- JS Leaflet -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <script>
        console.log('Test carte simple - Début');
        
        // Vérifier si Leaflet est chargé
        if (typeof L === 'undefined') {
            console.error('❌ Leaflet n\'est pas chargé');
            document.getElementById('map').innerHTML = '<div style="text-align: center; padding: 50px; color: red; font-size: 18px;">❌ ERREUR: Leaflet n\'est pas chargé</div>';
        } else {
            console.log('✅ Leaflet est chargé');
            
            try {
                // Coordonnées d'Adakpamé
                var lat = 6.1725;
                var lng = 1.2314;
                
                console.log('Création de la carte...');
                
                // Initialiser la carte
                var map = L.map('map').setView([lat, lng], 14);
                
                console.log('Ajout de la couche de fond...');
                
                // Ajouter la couche de fond
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a>'
                }).addTo(map);
                
                console.log('Ajout du marqueur...');
                
                // Ajouter un marqueur
                var marker = L.marker([lat, lng]).addTo(map);
                marker.bindPopup("<b>🏗️ Zone d'Adakpamé</b><br>Port Autonome de Lomé<br>Zone portuaire principale").openPopup();
                
                console.log('✅ Carte créée avec succès !');
                
            } catch (error) {
                console.error('❌ Erreur lors de la création de la carte:', error);
                document.getElementById('map').innerHTML = '<div style="text-align: center; padding: 50px; color: red; font-size: 18px;">❌ ERREUR: ' + error.message + '</div>';
            }
        }
    </script>

</body>
</html>





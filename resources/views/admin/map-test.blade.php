<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carte Interactive - Test</title>

    <!-- CSS Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        body {
            margin: 0;
            padding: 20px;
            font-family: Arial, sans-serif;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }
        
        #map {
            height: 600px;
            width: 100%;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .info-panel {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
        }
        
        .info-panel h3 {
            color: #495057;
            margin-top: 0;
        }
        
        .coordinates {
            background: #e9ecef;
            padding: 10px;
            border-radius: 5px;
            font-family: monospace;
            margin: 10px 0;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>🗺️ Carte Interactive - Test</h1>
        
        <!-- Conteneur pour la carte -->
        <div id="map"></div>
        
        <div class="info-panel">
            <h3>📍 Informations de la carte</h3>
            <p><strong>Centre :</strong> Port Autonome de Lomé, Togo</p>
            <p><strong>Coordonnées :</strong> <span class="coordinates">6.1725, 1.2314</span></p>
            <p><strong>Zoom :</strong> 13</p>
            <p><strong>Source :</strong> OpenStreetMap</p>
        </div>
    </div>

    <!-- JS Leaflet -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        // Initialiser la carte centrée sur Lomé, Togo
        var map = L.map('map').setView([6.1725, 1.2314], 13);

        // Ajouter la couche de fond (tiles) OpenStreetMap
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a> contributors'
        }).addTo(map);

        // Ajouter un marqueur pour le Port Autonome de Lomé
        var portMarker = L.marker([6.1725, 1.2314]).addTo(map);
        portMarker.bindPopup("<b>🏗️ Port Autonome de Lomé</b><br>Port principal du Togo<br>Zone de gestion des conteneurs").openPopup();

        // Ajouter quelques marqueurs supplémentaires pour tester
        var marker1 = L.marker([6.18, 1.21]).addTo(map);
        marker1.bindPopup("<b>📍 Point de contrôle 1</b><br>Zone de vérification des documents");

        var marker2 = L.marker([6.16, 1.24]).addTo(map);
        marker2.bindPopup("<b>🚛 Zone de parking</b><br>Stationnement des camions");

        var marker3 = L.marker([6.175, 1.22]).addTo(map);
        marker3.bindPopup("<b>⚡ Zone de déchargement</b><br>Déchargement des marchandises");

        // Ajouter un cercle pour délimiter une zone
        var circle = L.circle([6.1725, 1.2314], {
            color: 'red',
            fillColor: '#f03',
            fillOpacity: 0.2,
            radius: 500
        }).addTo(map);
        circle.bindPopup("<b>🔴 Zone portuaire</b><br>Rayon: 500 mètres");

        // Événement pour afficher les coordonnées du clic
        map.on('click', function(e) {
            var lat = e.latlng.lat.toFixed(4);
            var lng = e.latlng.lng.toFixed(4);
            L.popup()
                .setLatLng(e.latlng)
                .setContent("Coordonnées: " + lat + ", " + lng)
                .openOn(map);
        });
    </script>

</body>
</html>





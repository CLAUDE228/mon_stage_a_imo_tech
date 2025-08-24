@extends('layouts.app')

@section('title', 'Carte de la Zone Adakpamé')

@section('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" 
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" 
        crossorigin=""/>
    
    <style>
        /* Styles spécifiques à la carte */
        #map {
            height: 600px;
            width: 100%;
            border-radius: 10px;
            background-color: #f8f9fa;
            z-index: 1; /* Assure que la carte est au-dessus des éléments flottants */
        }
        .leaflet-container {
            z-index: 1; 
        }
    </style>
@endsection

@section('content')
<section class="hero-section py-5">
    <div class="container" data-aos="fade-up">
        <h1 class="hero-title text-center">🗺️ Carte Interactive</h1>
        <p class="hero-subtitle text-center">Visualisez la zone portuaire d'Adakpamé et les points d'intérêt.</p>
    </div>
</section>

<section class="py-4">
    <div class="container">
        <div class="row">
            <div class="col-12" data-aos="fade-up">
                <div class="card-custom p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="mb-0 text-dark-blue fw-bold">Carte de la Zone d'Adakpamé</h4>
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-sm btn-custom btn-primary-custom" onclick="window.location.reload();">
                                <i class="fas fa-sync-alt"></i> Actualiser
                            </button>
                            <button type="button" class="btn btn-sm btn-custom btn-secondary" onclick="alert('Cette carte délimite la zone d\'Adakpamé pour la gestion des camions.')">
                                <i class="fas fa-info-circle"></i> Infos
                            </button>
                        </div>
                    </div>
                    
                    <div id="map"></div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" 
    integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" 
    crossorigin=""></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        console.log('Test carte simple - Début');
        
        // Vérifier si Leaflet est chargé
        if (typeof L === 'undefined') {
            console.error('❌ Leaflet n\'est pas chargé');
            document.getElementById('map').innerHTML = '<div style="text-align: center; padding: 50px; color: red; font-size: 18px;">❌ ERREUR: Leaflet n\'est pas chargé</div>';
        } else {
            console.log('✅ Leaflet est chargé');
            
            try {
                // Coordonnées approximatives pour le centre d'Adakpamé
                const adakpameCenter = [6.1725, 1.2314];
                const initialZoom = 14;

                // Initialiser la carte
                var map = L.map('map').setView(adakpameCenter, initialZoom);
                
                // Ajouter la couche de fond OpenStreetMap
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a>'
                }).addTo(map);
                
                // Définir les coordonnées pour le polygone d'Adakpamé
                // Ces coordonnées sont des exemples, vous pouvez les ajuster pour une meilleure précision.
                var adakpamePolygonCoordinates = [
                    [6.175, 1.230],
                    [6.170, 1.240],
                    [6.165, 1.235],
                    [6.168, 1.225]
                ];

                // Créer et ajouter le polygone à la carte
                var adakpamePolygon = L.polygon(adakpamePolygonCoordinates, {
                    color: '#1e3a8a', // Couleur de la ligne
                    fillColor: '#3b82f6', // Couleur de remplissage
                    fillOpacity: 0.2
                }).addTo(map);

                // Adapter le zoom de la carte pour afficher le polygone en entier
                map.fitBounds(adakpamePolygon.getBounds());

                // Ajouter un popup au polygone
                adakpamePolygon.bindPopup("<b>Zone de gestion d'Adakpamé</b><br>Limite approximative pour les camions.");

                // Ajouter un marqueur pour le centre
                L.marker(adakpameCenter)
                    .addTo(map)
                    .bindPopup("<b>Point central d'Adakpamé</b>")
                    .openPopup();
                
                console.log('✅ Carte créée avec succès !');
                
            } catch (error) {
                console.error('❌ Erreur lors de la création de la carte:', error);
                document.getElementById('map').innerHTML = '<div style="text-align: center; padding: 50px; color: red; font-size: 18px;">❌ ERREUR: ' + error.message + '</div>';
            }
        }
    });
</script>
@endpush
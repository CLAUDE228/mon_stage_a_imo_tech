<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bon de Passage - Port Autonome de Lomé</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 20px;
            background: white;
        }
        .bon-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border: 2px solid #333;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #007bff;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .logo {
            font-size: 48px;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 10px;
        }
        .title {
            font-size: 32px;
            font-weight: bold;
            color: #333;
            margin: 10px 0;
        }
        .subtitle {
            font-size: 18px;
            color: #666;
            margin: 5px 0;
        }
        .bon-number {
            font-size: 20px;
            font-weight: bold;
            color: #007bff;
            margin-top: 10px;
        }
        .section {
            margin: 30px 0;
        }
        .section-title {
            font-size: 20px;
            font-weight: bold;
            color: #333;
            border-bottom: 2px solid #007bff;
            padding-bottom: 5px;
            margin-bottom: 15px;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin: 20px 0;
        }
        .info-item {
            margin: 10px 0;
        }
        .info-label {
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }
        .info-value {
            color: #666;
            padding: 5px 0;
        }
        .qr-signature-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin: 30px 0;
        }
        .qr-code, .signature-section {
            text-align: center;
        }
        .qr-code img {
            max-width: 200px;
            border: 2px solid #dee2e6;
            border-radius: 8px;
            padding: 10px;
            background: white;
        }
        .signature-image {
            max-width: 200px;
            border: 1px solid #dee2e6;
            border-radius: 5px;
        }
        .placeholder {
            width: 200px;
            height: 200px;
            border: 2px solid #dee2e6;
            border-radius: 8px;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            text-align: center;
            color: #666;
        }
        .footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #333;
        }
        .stamp {
            display: inline-block;
            background: #007bff;
            color: white;
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: bold;
            font-size: 16px;
        }
        .observations {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
        }
        @media print {
            body { margin: 0; }
            .bon-container { border: none; }
        }
    </style>
</head>
<body>
    <div class="bon-container">
        <div class="header">
            <div class="logo">PAL</div>
            <h1 class="title">Bon de Passage</h1>
            <p class="subtitle">Port Autonome de Lomé</p>
            <div class="bon-number">BON #{{ $data['request']->id }}</div>
        </div>

        <div class="section">
            <h2 class="section-title">Informations de la demande</h2>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Client</div>
                    <div class="info-value">{{ $data['request']->user->name }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Type d'opération</div>
                    <div class="info-value">
                        @if($data['request']->type === 'chargement')
                            Chargement
                        @else
                            Déchargement
                        @endif
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Chauffeur</div>
                    <div class="info-value">{{ $data['request']->driver_name }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Immatriculation</div>
                    <div class="info-value">{{ $data['request']->truck_registration }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Marchandise</div>
                    <div class="info-value">{{ $data['request']->cargo_type }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Poids/Volume</div>
                    <div class="info-value">{{ $data['request']->cargo_weight_volume ?? 'Non spécifié' }}</div>
                </div>
            </div>
        </div>

        <div class="section">
            <h2 class="section-title">Détails de l'opération</h2>
            <div class="info-item">
                <div class="info-label">Date et heure de l'opération portuaire</div>
                <div class="info-value">{{ \Carbon\Carbon::parse($data['operation_datetime'])->format('d/m/Y à H:i') }}</div>
            </div>
        </div>

        <div class="qr-signature-section">
            <div class="qr-code">
                <h3 class="section-title">Code QR d'identification</h3>
                @if($data['gd_available'])
                    <img src="{{ $data['qr_code_url'] }}" alt="QR Code" />
                @else
                    <div class="placeholder">
                        <div>
                            <strong>QR Code</strong><br>
                            <small>ID: {{ $data['qr_code_data']['requestId'] }}<br>
                            Camion: {{ $data['qr_code_data']['truckRegistration'] }}<br>
                            Chauffeur: {{ $data['qr_code_data']['driverName'] }}<br>
                            Type: {{ $data['qr_code_data']['type'] }}</small>
                        </div>
                    </div>
                @endif
                <p class="text-muted small">ID: {{ $data['qr_code_data']['requestId'] }} | Camion: {{ $data['qr_code_data']['truckRegistration'] }}</p>
            </div>
            <div class="signature-section">
                <h3 class="section-title">Signature de l'administrateur</h3>
                @if($data['gd_available'] && $data['signature'] && strpos($data['signature'], 'data:image') === 0)
                    <img src="{{ $data['signature'] }}" alt="Signature" class="signature-image" />
                @else
                    <div class="placeholder">
                        <div>
                            <strong>Signature</strong><br>
                            <small>Administrateur PAL<br>
                            Date: {{ now()->format('d/m/Y H:i') }}</small>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        @if($data['request']->observations)
        <div class="section">
            <h2 class="section-title">Observations</h2>
            <div class="observations">
                {{ $data['request']->observations }}
            </div>
        </div>
        @endif

        <div class="footer">
            <div class="stamp">VALIDÉ PAL</div>
            <p style="margin-top: 20px; color: #666;">
                Ce document est généré automatiquement par le système de gestion portuaire.<br>
                Date de génération: {{ now()->format('d/m/Y H:i') }}
                @if(!($data['gd_available'] ?? false))
                    <br><small style="color: #999;">Note: Images désactivées (extension GD non disponible)</small>
                @endif
            </p>
        </div>
    </div>
</body>
</html> 
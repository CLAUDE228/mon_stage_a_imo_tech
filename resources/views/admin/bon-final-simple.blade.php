<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bon de Passage - Port Autonome de Lomé</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 15px;
            background: white;
            color: #333;
            font-size: 12px;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #007bff;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .header h1 {
            color: #007bff;
            margin: 0;
            font-size: 20px;
        }
        .header p {
            margin: 3px 0;
            color: #666;
            font-size: 11px;
        }
        .passage-number {
            background: #007bff;
            color: white;
            padding: 8px;
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            border-radius: 5px;
            margin: 15px 0;
        }
        .section {
            margin-bottom: 15px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .section h3 {
            color: #007bff;
            margin-top: 0;
            border-bottom: 1px solid #eee;
            padding-bottom: 3px;
            font-size: 14px;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }
        .info-item {
            margin-bottom: 5px;
        }
        .info-label {
            font-weight: bold;
            color: #555;
            font-size: 11px;
        }
        .info-value {
            color: #333;
            font-size: 11px;
        }
        .qr-signature-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin: 15px 0;
        }
        .qr-section {
            text-align: center;
            padding: 10px;
            border: 2px dashed #007bff;
            border-radius: 8px;
        }
        .qr-placeholder {
            width: 120px;
            height: 120px;
            margin: 0 auto;
            border: 2px solid #007bff;
            border-radius: 8px;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            color: #007bff;
        }
        .signature-section {
            text-align: center;
            padding: 10px;
            border: 2px dashed #28a745;
            border-radius: 8px;
        }
        .signature-placeholder {
            width: 150px;
            height: 60px;
            margin: 0 auto;
            border: 2px solid #28a745;
            border-radius: 5px;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            color: #28a745;
        }
        .agent-signature-section {
            text-align: center;
            padding: 10px;
            border: 2px dashed #ffc107;
            border-radius: 8px;
            margin: 15px 0;
        }
        .agent-signature-placeholder {
            width: 150px;
            height: 60px;
            margin: 0 auto;
            border: 2px solid #ffc107;
            border-radius: 5px;
            background: #fffbf0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            color: #856404;
        }
        .footer {
            margin-top: 20px;
            text-align: center;
            border-top: 1px solid #ddd;
            padding-top: 10px;
            color: #666;
            font-size: 10px;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        .badge-primary {
            background: #007bff;
            color: white;
        }
        .badge-success {
            background: #28a745;
            color: white;
        }
        .alert {
            padding: 8px;
            border-radius: 4px;
            margin: 8px 0;
            font-size: 10px;
        }
        .alert-info {
            background: #d1ecf1;
            border: 1px solid #bee5eb;
            color: #0c5460;
        }
        .alert-warning {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
        }
        .compact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 5px;
        }
        .compact-item {
            font-size: 10px;
            margin-bottom: 3px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>BON DE PASSAGE</h1>
        <p>Port Autonome de Lomé</p>
        <p>Gestion numérique des demandes portuaires</p>
    </div>

    <!-- Numéro de passage -->
    <div class="passage-number">
        NUMÉRO DE PASSAGE : {{ $data['passageNumber'] }}
    </div>

    <div class="section">
        <h3>Informations de la demande</h3>
        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">Client:</span>
                <span class="info-value">{{ $data['request']->user->name }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Type d'opération:</span>
                <span class="info-value">
                    @if($data['request']->type === 'chargement')
                        <span class="badge badge-primary">Chargement</span>
                    @else
                        <span class="badge badge-success">Déchargement</span>
                    @endif
                </span>
            </div>
            <div class="info-item">
                <span class="info-label">Chauffeur:</span>
                <span class="info-value">{{ $data['request']->driver_name }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Immatriculation:</span>
                <span class="info-value">{{ $data['request']->truck_registration }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Marchandise:</span>
                <span class="info-value">{{ $data['request']->cargo_type }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Poids/Volume:</span>
                <span class="info-value">{{ $data['request']->cargo_weight_volume ?? 'Non spécifié' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Date d'opération:</span>
                <span class="info-value">{{ $data['request']->operation_date }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Heure d'opération:</span>
                <span class="info-value">{{ $data['operation_datetime'] }}</span>
            </div>
        </div>
    </div>

    <div class="section">
        <h3>Détails complémentaires</h3>
        <div class="compact-grid">
            <div class="compact-item">
                <span class="info-label">Observations:</span><br>
                <span class="info-value">{{ $data['request']->observations ?? 'Aucune' }}</span>
            </div>
            <div class="compact-item">
                <span class="info-label">Date de soumission:</span><br>
                <span class="info-value">{{ $data['request']->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <div class="compact-item">
                <span class="info-label">Statut:</span><br>
                <span class="info-value">{{ ucfirst($data['request']->status) }}</span>
            </div>
        </div>
    </div>

    <!-- QR Code et Signature Admin -->
    <div class="qr-signature-section">
        <div class="qr-section">
            <h3>Code QR d'identification</h3>
            @if($data['qr_svg_content'])
                <div style="max-width: 120px; margin: 0 auto; border: 2px solid #007bff; border-radius: 8px; padding: 5px; background: white;">
                    {!! $data['qr_svg_content'] !!}
                </div>
            @else
                <div class="qr-placeholder">
                    <div>
                        <strong>QR CODE</strong><br>
                        Passage: {{ $data['passageNumber'] }}<br>
                        Camion: {{ $data['qr_code_data']['truckRegistration'] }}<br>
                        Chauffeur: {{ $data['qr_code_data']['driverName'] }}<br>
                        Type: {{ $data['qr_code_data']['type'] }}
                    </div>
                </div>
            @endif
            <p style="margin-top: 5px; font-size: 9px; color: #666;">
                QR code pour identification camion
            </p>
        </div>
        
        <div class="signature-section">
            <h3>Signature de l'administrateur</h3>
            @if($data['signature'] && strpos($data['signature'], 'data:image') === 0)
                <img src="{{ $data['signature'] }}" style="max-width: 150px; max-height: 60px; border: 2px solid #28a745; border-radius: 5px; padding: 5px; background: white;" alt="Signature Admin">
            @else
                <div class="signature-placeholder">
                    <div>
                        <strong>SIGNATURE</strong><br>
                        Administrateur<br>
                        {{ date('d/m/Y H:i') }}
                    </div>
                </div>
            @endif
            <p style="margin-top: 5px; font-size: 9px; color: #666;">
                Signature électronique admin
            </p>
        </div>
    </div>

    <!-- Signature Agent de Contrôle -->
    <div class="agent-signature-section">
        <h3>Signature de l'agent de contrôle</h3>
        <div class="agent-signature-placeholder">
            <div>
                <strong>SIGNATURE AGENT</strong><br>
                Agent de contrôle<br>
                Date: _____________
            </div>
        </div>
        <p style="margin-top: 5px; font-size: 9px; color: #666;">
            Signature agent entrée/sortie
        </p>
    </div>

    <div class="alert alert-info">
        <strong>Instructions importantes :</strong>
        <ul style="margin: 5px 0; padding-left: 15px; font-size: 9px;">
            <li>Présenter ce bon à l'entrée du port</li>
            <li>QR code sera scanné pour confirmer l'arrivée</li>
            <li>Agent doit signer à l'entrée et à la sortie</li>
            <li>Conserver ce document pendant l'opération</li>
        </ul>
    </div>

    <div class="alert alert-warning">
        <strong>Instructions agent de contrôle :</strong>
        <ul style="margin: 5px 0; padding-left: 15px; font-size: 9px;">
            <li>Scanner le QR code à l'arrivée</li>
            <li>Signer dans l'espace réservé</li>
            <li>Confirmer l'entrée dans le système</li>
            <li>Signer à nouveau à la sortie</li>
        </ul>
    </div>

    <div class="footer">
        <p><strong>Port Autonome de Lomé</strong></p>
        <p>Gestion numérique des demandes portuaires</p>
        <p>Document généré le {{ date('d/m/Y à H:i') }}</p>
        <p>Numéro de passage : {{ $data['passageNumber'] }}</p>
        @if(!($data['gd_available'] ?? false))
            <p style="color: #999; font-size: 9px;">Note: Images désactivées (extension GD non disponible)</p>
        @endif
    </div>
</body>
</html> 
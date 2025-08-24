<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bon de Passage - Port Autonome de Lomé</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Arial', sans-serif; background: white; }
        .bon-container { max-width: 800px; margin: 0 auto; background: white; }
        .header { background: #1e3c72; color: white; padding: 20px; text-align: center; }
        .logo { width: 60px; height: 60px; margin: 0 auto 15px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 18px; font-weight: bold; color: #1e3c72; }
        .header h1 { font-size: 2em; margin-bottom: 8px; }
        .content { padding: 30px; }
        .info-grid { display: table; width: 100%; margin-bottom: 30px; }
        .info-section { display: table-cell; width: 50%; vertical-align: top; padding: 0 15px; }
        .info-section:first-child { padding-left: 0; }
        .info-section:last-child { padding-right: 0; }
        .info-section h3 { color: #1e3c72; margin-bottom: 12px; font-size: 1.2em; }
        .info-row { display: table; width: 100%; margin-bottom: 8px; }
        .info-label { display: table-cell; width: 40%; font-weight: bold; color: #495057; }
        .info-value { display: table-cell; width: 60%; color: #212529; }
        .badge { padding: 3px 10px; border-radius: 15px; font-size: 0.8em; font-weight: bold; }
        .badge-primary { background: #007bff; color: white; }
        .badge-success { background: #28a745; color: white; }
        .qr-signature-section { display: table; width: 100%; margin-bottom: 30px; }
        .qr-section, .signature-section { display: table-cell; width: 50%; vertical-align: top; padding: 0 15px; }
        .qr-section:first-child { padding-left: 0; }
        .signature-section:last-child { padding-right: 0; }
        .qr-section { background: #e8f5e8; padding: 20px; border-radius: 8px; text-align: center; border: 2px solid #28a745; }
        .qr-section h3 { color: #28a745; margin-bottom: 12px; font-size: 1.2em; }
        .qr-code { background: white; padding: 15px; border-radius: 8px; display: inline-block; margin: 10px 0; border: 2px solid #28a745; }
        .signature-section { background: #f8f9fa; padding: 20px; border-radius: 8px; text-align: center; border: 2px solid #1e3c72; }
        .signature-section h3 { color: #1e3c72; margin-bottom: 12px; font-size: 1.2em; }
        .signature-image { background: white; padding: 15px; border-radius: 8px; display: inline-block; margin: 10px 0; border: 2px solid #1e3c72; max-width: 250px; }
        .footer { background: #f8f9fa; padding: 15px; text-align: center; border-top: 2px solid #e9ecef; }
        .page-break { page-break-before: always; }
    </style>
</head>
<body>
    <div class="bon-container">
        <div class="header">
            <div class="logo">PAL</div>
            <h1>Port Autonome de Lomé</h1>
            <p>Bon de {{ ucfirst($request->type) }} - Demande #{{ $request->id }}</p>
        </div>

        <div class="content">
            <div class="info-grid">
                <div class="info-section">
                    <h3>📋 Informations du client</h3>
                    <div class="info-row">
                        <span class="info-label">Nom complet :</span>
                        <span class="info-value">{{ $request->user->name }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Email :</span>
                        <span class="info-value">{{ $request->user->email }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Téléphone :</span>
                        <span class="info-value">{{ $request->user->phone_number ?? 'Non renseigné' }}</span>
                    </div>
                </div>

                <div class="info-section">
                    <h3>📋 Détails de l'opération</h3>
                    <div class="info-row">
                        <span class="info-label">Type d'opération :</span>
                        <span class="info-value">
                            @if($request->type === 'chargement')
                                <span class="badge badge-primary">Chargement</span>
                            @else
                                <span class="badge badge-success">Déchargement</span>
                            @endif
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Chauffeur :</span>
                        <span class="info-value">{{ $request->driver_name }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Immatriculation :</span>
                        <span class="info-value"><code>{{ $request->truck_registration }}</code></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Marchandise :</span>
                        <span class="info-value">{{ $request->cargo_type }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Poids/Volume :</span>
                        <span class="info-value">{{ $request->cargo_weight_volume ?? 'Non renseigné' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Date d'opération :</span>
                        <span class="info-value">{{ $request->operation_date ? $request->operation_date->format('d/m/Y') : 'Non définie' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Heure d'opération :</span>
                        <span class="info-value">{{ $request->operation_time ?? 'Non définie' }}</span>
                    </div>
                </div>
            </div>

            <div class="qr-signature-section">
                <div class="qr-section">
                    <h3>📱 QR Code de numérotation</h3>
                    <div class="qr-code">
                        @if(isset($qrCodeBase64) && $qrCodeBase64)
                            <img src="data:image/png;base64,{{ $qrCodeBase64 }}" alt="QR Code" style="width: 150px; height: 150px;">
                        @else
                            <div style="width:150px;height:150px;background:#fff;border:2px solid #1e3c72;display:flex;align-items:center;justify-content:center;font-family:monospace;font-size:6px;text-align:center;word-break:break-all;margin:0 auto;">
                                QR Code non disponible
                            </div>
                        @endif
                    </div>
                    <p style="font-size: 0.8em; color: #28a745; margin-top: 8px;">
                        <strong>Scannez ce QR code à l'entrée du port</strong>
                    </p>
                </div>

                <div class="signature-section">
                    <h3>✍️ Signature de l'agent</h3>
                    <div class="signature-image">
                        @if(isset($signatureBase64) && $signatureBase64)
                            <img src="data:image/png;base64,{{ $signatureBase64 }}" alt="Signature" style="max-width: 200px; max-height: 80px;">
                        @else
                            <div style="width:200px;height:80px;background:#fff;border:2px solid #1e3c72;display:flex;align-items:center;justify-content:center;font-family:monospace;font-size:10px;color:#6c757d;">
                                Signature non disponible
                            </div>
                        @endif
                    </div>
                    <p style="font-size: 0.8em; color: #1e3c72; margin-top: 8px;">
                        <strong>Agent : {{ auth()->user()->name ?? 'Administrateur' }}</strong>
                    </p>
                </div>
            </div>

            @if($request->observations)
            <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #1e3c72;">
                <h3 style="color: #1e3c72; margin-bottom: 8px; font-size: 1.1em;">📝 Observations</h3>
                <p style="color: #495057; font-style: italic;">{{ $request->observations }}</p>
            </div>
            @endif

            <div class="footer">
                <p><strong>Bon généré le :</strong> {{ now()->format('d/m/Y à H:i:s') }}</p>
                <p><strong>Numéro de passage :</strong> PAL-{{ date('Y') }}-{{ str_pad($request->id, 4, '0', STR_PAD_LEFT) }}</p>
                <p style="font-size: 0.8em; color: #6c757d; margin-top: 10px;">
                    Ce document est généré automatiquement par le système de gestion du Port Autonome de Lomé
                </p>
            </div>
        </div>
    </div>
</body>
</html> 
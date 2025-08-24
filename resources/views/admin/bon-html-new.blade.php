<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bon de Passage - Port Autonome de Lomé</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Arial', sans-serif; background: #f5f5f5; padding: 20px; }
        .bon-container { max-width: 800px; margin: 0 auto; background: white; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); overflow: hidden; }
        .header { background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); color: white; padding: 30px; text-align: center; }
        .logo { width: 80px; height: 80px; margin: 0 auto 20px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: bold; color: #1e3c72; }
        .header h1 { font-size: 2.5em; margin-bottom: 10px; text-shadow: 2px 2px 4px rgba(0,0,0,0.3); }
        .content { padding: 40px; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 40px; }
        .info-section { background: #f8f9fa; padding: 25px; border-radius: 10px; border-left: 5px solid #1e3c72; }
        .info-section h3 { color: #1e3c72; margin-bottom: 15px; font-size: 1.3em; }
        .info-row { display: flex; justify-content: space-between; margin-bottom: 10px; padding: 8px 0; border-bottom: 1px solid #e9ecef; }
        .info-label { font-weight: bold; color: #495057; }
        .info-value { color: #212529; }
        .badge { padding: 5px 15px; border-radius: 20px; font-size: 0.9em; font-weight: bold; }
        .badge-primary { background: #007bff; color: white; }
        .badge-success { background: #28a745; color: white; }
        .qr-signature-section { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 40px; }
        .qr-section { background: #e8f5e8; padding: 25px; border-radius: 10px; text-align: center; border: 2px solid #28a745; }
        .qr-section h3 { color: #28a745; margin-bottom: 15px; font-size: 1.3em; }
        .qr-code { background: white; padding: 20px; border-radius: 10px; display: inline-block; margin: 15px 0; border: 2px solid #28a745; }
        .signature-section { background: #f8f9fa; padding: 25px; border-radius: 10px; text-align: center; border: 2px solid #1e3c72; }
        .signature-section h3 { color: #1e3c72; margin-bottom: 15px; font-size: 1.3em; }
        .signature-image { background: white; padding: 20px; border-radius: 10px; display: inline-block; margin: 15px 0; border: 2px solid #1e3c72; max-width: 300px; }
        .footer { background: #f8f9fa; padding: 20px; text-align: center; border-top: 2px solid #e9ecef; }
        .action-buttons { text-align: center; margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: 10px; }
        .btn { padding: 12px 25px; border: none; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; margin: 0 10px; transition: all 0.3s; display: inline-flex; align-items: center; text-decoration: none; }
        .btn-primary { background: #1e3c72; color: white; }
        .btn-success { background: #28a745; color: white; }
        .btn-info { background: #17a2b8; color: white; }
        @media print { body { background: white; padding: 0; } .bon-container { box-shadow: none; border-radius: 0; } .action-buttons { display: none; } }
        @media (max-width: 768px) { .info-grid, .qr-signature-section { grid-template-columns: 1fr; } .header h1 { font-size: 2em; } .content { padding: 20px; } }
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
                        <span class="info-value">{{ $request->user->phone_number }}</span>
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
                            <img src="data:image/png;base64,{{ $qrCodeBase64 }}" alt="QR Code" style="width: 200px; height: 200px;">
                        @else
                            <div style="width:200px;height:200px;background:#fff;border:2px solid #1e3c72;display:flex;align-items:center;justify-content:center;font-family:monospace;font-size:8px;text-align:center;word-break:break-all;margin:0 auto;">
                                QR Code non disponible
                            </div>
                        @endif
                    </div>
                    <p style="font-size: 0.9em; color: #28a745; margin-top: 10px;">
                        <strong>Scannez ce QR code à l'entrée du port</strong>
                    </p>
                </div>

                <div class="signature-section">
                    <h3>✍️ Signature de l'agent</h3>
                    <div class="signature-image">
                        @if(isset($signatureBase64) && $signatureBase64)
                            <img src="data:image/png;base64,{{ $signatureBase64 }}" alt="Signature" style="max-width: 250px; max-height: 100px;">
                        @else
                            <div style="width:250px;height:100px;background:#fff;border:2px solid #1e3c72;display:flex;align-items:center;justify-content:center;font-family:monospace;font-size:12px;color:#6c757d;">
                                Signature non disponible
                            </div>
                        @endif
                    </div>
                    <p style="font-size: 0.9em; color: #1e3c72; margin-top: 10px;">
                        <strong>Agent : {{ auth()->user()->name }}</strong>
                    </p>
                </div>
            </div>

            <div class="footer">
                <p><strong>Bon généré le :</strong> {{ now()->format('d/m/Y à H:i:s') }}</p>
                <p><strong>Numéro de passage :</strong> PAL-{{ date('Y') }}-{{ str_pad($request->id, 4, '0', STR_PAD_LEFT) }}</p>
            </div>
        </div>

        <div class="action-buttons">
            <button onclick="window.print()" class="btn btn-primary">🖨️ Imprimer le bon</button>
            <button onclick="sendEmail()" class="btn btn-success">📧 Envoyer par email</button>
            <a href="{{ route('admin.validated-requests') }}" class="btn btn-info">🔙 Retour aux demandes</a>
        </div>
    </div>

    <script>
        function sendEmail() {
            const button = event.target;
            const originalText = button.innerHTML;
            button.innerHTML = '⏳ Envoi en cours...';
            button.disabled = true;
            
            fetch('{{ route("admin.send-bon-email", $request->id) }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✅ Bon envoyé par email avec succès !');
                } else {
                    alert('❌ Erreur lors de l\'envoi : ' + data.message);
                }
            })
            .catch(error => {
                alert('❌ Erreur lors de l\'envoi : ' + error.message);
            })
            .finally(() => {
                button.innerHTML = originalText;
                button.disabled = false;
            });
        }
    </script>
</body>
</html> 
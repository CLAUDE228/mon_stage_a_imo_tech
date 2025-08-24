<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bon de Passage Final - PAL</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            padding: 30px;
            text-align: center;
            position: relative;
        }

        .logo {
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: bold;
            color: #1e3c72;
        }

        .title {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .subtitle {
            font-size: 16px;
            opacity: 0.9;
        }

        .passage-number {
            background: rgba(255,255,255,0.2);
            padding: 10px 20px;
            border-radius: 25px;
            margin-top: 15px;
            font-size: 18px;
            font-weight: bold;
        }

        .content {
            padding: 40px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 40px;
        }

        .info-item {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid #1e3c72;
        }

        .info-label {
            font-weight: bold;
            color: #1e3c72;
            margin-bottom: 8px;
            font-size: 14px;
            text-transform: uppercase;
        }

        .info-value {
            font-size: 16px;
            color: #333;
        }

        .qr-signature-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 40px;
        }

        .qr-section, .signature-section {
            text-align: center;
            background: #f8f9fa;
            padding: 30px;
            border-radius: 10px;
        }

        .qr-section h3, .signature-section h3 {
            color: #1e3c72;
            margin-bottom: 20px;
            font-size: 18px;
        }

        .qr-code {
            width: 200px;
            height: 200px;
            margin: 0 auto;
            border: 2px solid #1e3c72;
            border-radius: 10px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .signature-display {
            width: 250px;
            height: 100px;
            margin: 0 auto;
            border: 2px solid #1e3c72;
            border-radius: 10px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .footer {
            background: #f8f9fa;
            padding: 30px;
            text-align: center;
            border-top: 2px solid #e9ecef;
        }

        .footer h3 {
            color: #1e3c72;
            margin-bottom: 15px;
        }

        .timestamp {
            color: #666;
            font-size: 14px;
        }

        .print-button {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 25px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
        }

        .print-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(30,60,114,0.3);
        }

        .print-button:active {
            transform: translateY(0);
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }
            
            .container {
                box-shadow: none;
                border-radius: 0;
            }
            
            .print-button {
                display: none;
            }
        }

        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status-validated {
            background: #d4edda;
            color: #155724;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header avec Logo -->
        <div class="header">
            <div class="logo">PAL</div>
            <div class="title">PORT AUTONOME DE LOMÉ</div>
            <div class="subtitle">BON DE PASSAGE FINAL</div>
            <div class="passage-number">{{ $data['passageNumber'] }}</div>
        </div>

        <!-- Contenu Principal -->
        <div class="content">
            <!-- Informations de la Demande -->
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Numéro de Demande</div>
                    <div class="info-value">{{ $data['request']->id }}</div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Type d'Opération</div>
                    <div class="info-value">{{ ucfirst($data['request']->type) }}</div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Camion</div>
                    <div class="info-value">{{ $data['request']->truck_registration }}</div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Chauffeur</div>
                    <div class="info-value">{{ $data['request']->driver_name }}</div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Marchandise</div>
                    <div class="info-value">{{ $data['request']->cargo_type }}</div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Date d'Opération</div>
                    <div class="info-value">{{ $data['operation_datetime'] }}</div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Statut</div>
                    <div class="info-value">
                        <span class="status-badge status-{{ $data['request']->status }}">
                            {{ $data['request']->status }}
                        </span>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Client</div>
                    <div class="info-value">{{ $data['request']->user->name ?? 'N/A' }}</div>
                </div>
            </div>

            <!-- QR Code et Signature -->
            <div class="qr-signature-section">
                <div class="qr-section">
                    <h3>QR Code d'Identification</h3>
                    <div class="qr-code">
                        <img src="{{ $data['qr_code_url'] }}" alt="QR Code" style="width: 180px; height: 180px;">
                    </div>
                    <p style="margin-top: 15px; font-size: 12px; color: #666;">
                        Scannez pour vérifier l'authenticité
                    </p>
                </div>
                
                <div class="signature-section">
                    <h3>Signature Électronique</h3>
                    <div class="signature-display">
                        <img src="{{ $data['signature'] }}" alt="Signature" style="max-width: 220px; max-height: 80px;">
                    </div>
                    <p style="margin-top: 15px; font-size: 12px; color: #666;">
                        Capturée le {{ now()->format('d/m/Y H:i:s') }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <h3>DOCUMENT OFFICIEL</h3>
            <p class="timestamp">
                Généré le {{ now()->format('d/m/Y H:i:s') }} par le système PAL
            </p>
            <p style="margin-top: 10px; font-size: 12px; color: #666;">
                Ce document est valide pour le passage au port autonome de Lomé
            </p>
        </div>
    </div>

    <!-- Bouton d'Impression -->
    <div style="text-align: center; margin-top: 30px;">
        <button class="print-button" onclick="window.print()">
            🖨️ Imprimer le Bon de Passage
        </button>
    </div>

    <script>
        // Auto-focus sur le bouton d'impression
        document.addEventListener('DOMContentLoaded', function() {
            // Ajouter une animation de chargement
            setTimeout(() => {
                document.querySelector('.print-button').style.opacity = '1';
            }, 500);
        });

        // Confirmation avant impression
        function confirmPrint() {
            if (confirm('Voulez-vous imprimer ce bon de passage ?')) {
                window.print();
            }
        }
    </script>
</body>
</html> 
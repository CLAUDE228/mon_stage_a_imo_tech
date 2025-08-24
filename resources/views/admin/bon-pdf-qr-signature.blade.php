<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bon de passage - Port Autonome de Lomé</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #eef3f9;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 900px;
            margin: 30px auto;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .header {
            background: #003366;
            color: white;
            text-align: center;
            padding: 20px 15px;
            position: relative;
        }
        .header img {
            position: absolute;
            left: 20px;
            top: 15px;
            height: 60px;
        }
        .header h1 {
            margin: 0;
            font-size: 1.8em;
        }
        .header p {
            margin: 4px 0 0;
            font-size: 1.1em;
            font-weight: 300;
        }
        .content {
            padding: 30px;
        }
        .section-title {
            color: #003366;
            font-size: 1.2em;
            font-weight: bold;
            margin-top: 20px;
            margin-bottom: 10px;
            border-left: 4px solid #007bff;
            padding-left: 10px;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        .info-table th, .info-table td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }
        .info-table th {
            background-color: #f1f6fb;
            color: #003366;
        }
        .img-block {
            text-align: center;
            margin: 15px 0;
        }
        .img-block img {
            border-radius: 8px;
            border: 1px solid #ccc;
            max-width: 200px;
            max-height: 200px;
        }
        .signatures-row {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 40px;
        }
        .signature-zone {
            flex: 1;
            min-width: 280px;
            background: #f9fafb;
            border: 2px dashed #aaa;
            border-radius: 8px;
            text-align: center;
            padding: 15px;
        }
        .signature-zone img {
            max-width: 180px;
            max-height: 80px;
        }
        .signature-label {
            font-weight: bold;
            color: #555;
            margin-bottom: 8px;
        }
        .signer-name {
            margin-top: 8px;
            color: #003366;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2 style="margin:0;">Bon de passage - Port Autonome de Lomé</h2>
            <div style="font-size:1.1em; font-weight:400;">PDF avec QR code & Signature électronique</div>
            <div style="margin-top:10px; font-size:1.3em; font-weight:bold; color:#ffe082; letter-spacing:2px;">
                N° de passage : {{ $passageNumber }}
            </div>
        </div>
        <div class="content">
            <div class="section-title">Détails du bon de passage</div>
            <table class="info-table">
                <tr><th>Client</th><td>{{ $request->user->name }}</td></tr>
                <tr><th>Type</th><td>{{ $request->type }}</td></tr>
                <tr><th>Chauffeur</th><td>{{ $request->driver_name }}</td></tr>
                <tr><th>Immatriculation</th><td>{{ $request->truck_registration }}</td></tr>
                <tr><th>Marchandise</th><td>{{ $request->cargo_type }}</td></tr>
                <tr><th>Poids/Volume</th><td>{{ $request->cargo_weight_volume ?? 'Non spécifié' }}</td></tr>
                <tr><th>Date et heure d'opération</th><td>{{ $operationDatetime }}</td></tr>
                <tr><th>Date de soumission</th><td>{{ $request->created_at->format('d/m/Y H:i') }}</td></tr>
            </table>

            <div class="section-title">QR Code du bon</div>
            <div class="img-block">
                @if($qrImage)
                    <img src="{{ $qrImage }}" alt="QR Code">
                @else
                    <em>Pas d'image QR code</em>
                @endif
            </div>

            <div class="section-title">Signatures</div>
            <div class="signatures-row">
                <div class="signature-zone">
                    <div class="signature-label">Signature électronique de l'agent</div>
                    @if($signatureImage)
                        <img src="{{ $signatureImage }}" alt="Signature">
                    @else
                        <em>Pas d'image signature</em>
                    @endif
                    <div class="signer-name">{{ $signerName }}</div>
                </div>
                <div class="signature-zone">
                    <div class="signature-label">Signature de l'agent au portail</div>
                    <div style="height:60px;"></div>
                    <div class="signer-name" style="color:#aaa;">(à compléter au portail)</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

<script type="text/php">
if (isset($pdf)) {
    $text = "Page {PAGE_NUM} / {PAGE_COUNT}";
    $size = 9;
    $font = $fontMetrics->get_font("helvetica", "normal");
    // x, y pour le coin bas droit (A4 ~ 595x842 points), ajuster si besoin
    $pdf->page_text(520, 820, $text, $font, $size, [0,0,0]);
}
</script>

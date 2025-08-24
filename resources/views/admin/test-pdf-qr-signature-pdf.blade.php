<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>PDF Test QR + Signature</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        .section { margin-bottom: 30px; }
        .img-block { margin: 10px 0; }
        .img-block img { border: 1px solid #888; border-radius: 6px; max-width: 220px; max-height: 220px; }
        .label { font-weight: bold; margin-bottom: 4px; display: block; }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Test PDF avec QR code & Signature</h2>
    <div class="section">
        <span class="label">Informations :</span>
        <div>{{ $info }}</div>
    </div>
    <div class="section">
        <span class="label">QR Code :</span>
        <div class="img-block">
            @if($qrImage)
                <img src="{{ $qrImage }}" alt="QR Code" />
            @else
                <em>Pas d'image QR code</em>
            @endif
        </div>
    </div>
    <div class="section">
        <span class="label">Signature électronique :</span>
        <div class="img-block">
            @if($signatureImage)
                <img src="{{ $signatureImage }}" alt="Signature électronique" />
            @else
                <em>Pas d'image signature</em>
            @endif
        </div>
    </div>
</body>
</html>
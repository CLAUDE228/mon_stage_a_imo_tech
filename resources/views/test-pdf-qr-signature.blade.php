<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Test PDF QR + Signature</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        .container { max-width: 600px; margin: 30px auto; background: #fafafa; border-radius: 8px; box-shadow: 0 2px 8px #eee; padding: 30px; }
        .form-group { margin-bottom: 18px; }
        label { font-weight: 500; }
        .qr-container, .signature-container { margin-bottom: 20px; }
        .signature-canvas { border: 2px solid #333; border-radius: 4px; background: #fff; display: block; margin: 0 auto 10px auto; }
        .btn { padding: 8px 16px; background: #007bff; color: #fff; border: none; border-radius: 4px; cursor: pointer; margin-right: 8px; }
        .btn:active { background: #0056b3; }
        .output-img { margin-top: 10px; max-width: 100%; border: 1px solid #aaa; }
    </style>
</head>
<body>
<div class="container">
    <h2 style="text-align:center">Test génération PDF avec QR code & signature</h2>
    <form id="pdfForm" method="POST" action="{{ route('test.pdf.qr.signature.generate') }}">
        @csrf
        <div class="form-group">
            <label for="info">Informations à inclure dans le PDF :</label>
            <input type="text" id="info" name="info" class="form-control" value="Ceci est un test PDF avec QR et signature" required />
        </div>
        <div class="qr-container">
            <label>QR Code :</label>
            <div id="qrcode"></div>
            <input type="hidden" name="qr_image" id="qr_image" />
            <input type="text" id="qrText" value="Test QR PDF" style="width:90%" />
            <button type="button" class="btn" onclick="generateQR()">Générer QR</button>
        </div>
        <div class="signature-container">
            <label>Signature électronique :</label>
            <canvas id="signature-pad" class="signature-canvas" width="300" height="120"></canvas>
            <input type="hidden" name="signature_image" id="signature_image" />
            <div>
                <button type="button" class="btn" onclick="clearSignature()">Effacer</button>
                <button type="button" class="btn" onclick="saveSignature()">Sauvegarder</button>
            </div>
            <div id="signature-image-preview"></div>
        </div>
        <button type="submit" class="btn">Générer le PDF</button>
    </form>
</div>
<!-- QRCode.js CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    // QR Code
    let qr;
    function generateQR() {
        const text = document.getElementById('qrText').value;
        document.getElementById('qrcode').innerHTML = '';
        qr = new QRCode(document.getElementById('qrcode'), {
            text: text,
            width: 180,
            height: 180
        });
        setTimeout(saveQrImage, 500); // attendre le rendu
    }
    function saveQrImage() {
        // Récupérer l'image du QR code (canvas ou img)
        let qrImg = document.querySelector('#qrcode img') || document.querySelector('#qrcode canvas');
        if (qrImg) {
            let dataUrl = qrImg.tagName === 'IMG' ? qrImg.src : qrImg.toDataURL();
            document.getElementById('qr_image').value = dataUrl;
        }
    }
    window.onload = function() {
        generateQR();
    };
</script>
<script>
    // Signature électronique
    const canvas = document.getElementById('signature-pad');
    const ctx = canvas.getContext('2d');
    let drawing = false;
    let lastX = 0, lastY = 0;
    function startDraw(e) {
        drawing = true;
        [lastX, lastY] = getXY(e);
    }
    function draw(e) {
        if (!drawing) return;
        const [x, y] = getXY(e);
        ctx.beginPath();
        ctx.moveTo(lastX, lastY);
        ctx.lineTo(x, y);
        ctx.strokeStyle = '#222';
        ctx.lineWidth = 2;
        ctx.stroke();
        [lastX, lastY] = [x, y];
    }
    function stopDraw() { drawing = false; }
    function getXY(e) {
        if (e.touches) {
            const rect = canvas.getBoundingClientRect();
            return [e.touches[0].clientX - rect.left, e.touches[0].clientY - rect.top];
        } else {
            return [e.offsetX, e.offsetY];
        }
    }
    // Souris
    canvas.addEventListener('mousedown', startDraw);
    canvas.addEventListener('mousemove', draw);
    canvas.addEventListener('mouseup', stopDraw);
    canvas.addEventListener('mouseout', stopDraw);
    // Tactile
    canvas.addEventListener('touchstart', startDraw);
    canvas.addEventListener('touchmove', function(e){ draw(e); e.preventDefault(); });
    canvas.addEventListener('touchend', stopDraw);
    function clearSignature() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        document.getElementById('signature-image-preview').innerHTML = '';
        document.getElementById('signature_image').value = '';
    }
    function saveSignature() {
        const dataURL = canvas.toDataURL();
        document.getElementById('signature-image-preview').innerHTML = '<img src="'+dataURL+'" class="output-img" />';
        document.getElementById('signature_image').value = dataURL;
    }
</script>
<script>
    // Avant soumission, s'assurer que les images sont bien enregistrées
    document.getElementById('pdfForm').addEventListener('submit', function(e) {
        saveQrImage();
        saveSignature();
    });
</script>
</body>
</html>
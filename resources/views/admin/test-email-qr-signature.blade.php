@extends('layouts.app')

@section('title', 'Test Email QR Signature')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4><i class="fas fa-envelope me-2"></i>Test d'envoi d'email avec QR & Signature</h4>
                </div>
                <div class="card-body">
                    <form id="pdfForm" method="POST" action="{{ route('test.email.qr.signature.post') }}">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="email">Email de destination :</label>
                            <input type="email" id="email" name="email" class="form-control" value="dogbekomlajeanclaude@gmail.com" required />
                        </div>
                        <div class="qr-container mb-3">
                            <label>QR Code :</label>
                            <div id="qrcode"></div>
                            <input type="hidden" name="qr_image" id="qr_image" />
                            <input type="text" id="qrText" value="" style="width:90%" />
                            <button type="button" class="btn btn-primary mt-2" onclick="generateQR()">Générer QR</button>
                        </div>
                        <div class="signature-container mb-3">
                            <label>Signature électronique :</label>
                            <input type="text" id="signer_name" name="signer_name" class="form-control mb-2" 
                                   value="{{ auth()->user() ? auth()->user()->name : 'Utilisateur Test' }}" readonly required />
                            <canvas id="signature-pad" class="signature-canvas" width="300" height="120"></canvas>
                            <input type="hidden" name="signature_image" id="signature_image" />
                            <div class="mt-2">
                                <button type="button" class="btn btn-secondary" onclick="clearSignature()">Effacer</button>
                                <button type="button" class="btn btn-success" onclick="saveSignature()">Sauvegarder</button>
                            </div>
                            <div id="signature-image-preview"></div>
                        </div>
                        <button type="submit" class="btn btn-danger">Envoyer le PDF par email</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.signature-canvas {
    border: 2px solid #ccc;
    border-radius: 5px;
    background: white;
}
.output-img {
    max-width: 200px;
    border: 1px solid #ccc;
    border-radius: 5px;
    margin-top: 10px;
}
#qrcode {
    text-align: center;
    margin: 10px 0;
}
#qrcode img {
    border: 1px solid #ccc;
    border-radius: 5px;
}
</style>

@endsection

@push('scripts')
<!-- QRCode.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
<script>
    let qr;
    function generateQR() {
        const testData = {
            id: "TEST-001",
            client: "Client Test",
            type: "dechargement",
            driver: "Chauffeur Test",
            truck: "TG-TEST-123",
            cargo: "Marchandise Test",
            weight_volume: "25 TONNES",
            operation_date: "2025-08-06",
            submission_date: new Date().toLocaleString('fr-FR'),
            unique_id: "TEST-" + Date.now()
        };
        const text = JSON.stringify(testData);
        document.getElementById('qrText').value = text;
        document.getElementById('qrcode').innerHTML = '';
        qr = new QRCode(document.getElementById('qrcode'), {
            text: text,
            width: 180,
            height: 180
        });
        setTimeout(saveQrImage, 500);
    }
    function saveQrImage() {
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
    
    function stopDraw() { 
        drawing = false; 
    }
    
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
    canvas.addEventListener('touchmove', function(e){ 
        draw(e); 
        e.preventDefault(); 
    });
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
@endpush

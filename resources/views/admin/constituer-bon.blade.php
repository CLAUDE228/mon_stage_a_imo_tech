@extends('layouts.app')

@section('title', 'Constituer le bon - Port Autonome de Lomé')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informations du bon validé</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                            <p><strong>ID Demande :</strong> #{{ $request->id }}</p>
                            <p><strong>Client :</strong> {{ $request->user->name }}</p>
                            <p><strong>Type :</strong> {{ $request->type }}</p>
                            <p><strong>Chauffeur :</strong> {{ $request->driver_name }}</p>
                            <p><strong>Immatriculation :</strong> {{ $request->truck_registration }}</p>
                                    </div>
                                    <div class="col-md-6">
                            <p><strong>Marchandise :</strong> {{ $request->cargo_type }}</p>
                            <p><strong>Poids/Volume :</strong> {{ $request->cargo_weight_volume ?? 'Non spécifié' }}</p>
                            <p><strong>Date d'opération :</strong> {{ $request->operation_date }}</p>
                            <p><strong>Observations :</strong> {{ $request->observations ?? 'Aucune' }}</p>
                            <p><strong>Date de soumission :</strong> {{ $request->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-custom p-4">
                <h2 class="fw-bold mb-4 text-center">
                    <i class="fas fa-file-pdf me-2"></i>Constituer le bon de passage
                </h2>
                <form id="pdfForm" method="POST" action="{{ route('admin.generate-bon-pdf-qr-signature', ['id' => $request->id]) }}">
                    @csrf
                    <div class="form-group mb-3">
                        <label for="info">Informations à inclure dans le PDF :</label>
                        <input type="text" id="info" name="info" class="form-control" value="Bon de passage #{{ $request->id }} - {{ $request->user->name }}" required />
                                </div>
                    <div class="form-group mb-3">
                        <label for="operation_datetime">Date et heure de l'opération portuaire :</label>
                        <input type="datetime-local" id="operation_datetime" name="operation_datetime" class="form-control" required />
                    </div>
                    <div class="qr-container mb-3">
                        <label>QR Code :</label>
                        <div id="qrcode"></div>
                        <input type="hidden" name="qr_image" id="qr_image" />
                        <input type="hidden" name="qr_data" id="qr_data" />
                        <input type="text" id="qrText" value="Bon #{{ $request->id }} - {{ $request->user->name }}" style="width:90%" />
                        <button type="button" class="btn btn-primary mt-2" onclick="generateQR()">Générer QR</button>
                    </div>
                    <div class="signature-container mb-3">
                        <label>Signature électronique :</label>
                        <input type="text" id="signer_name" name="signer_name" class="form-control mb-2" placeholder="Nom du signataire" value="{{ auth()->user()->name }}" readonly required />
                        <canvas id="signature-pad" class="signature-canvas" width="300" height="120"></canvas>
                        <input type="hidden" name="signature_image" id="signature_image" />
                        <div class="mt-2">
                            <button type="button" class="btn btn-secondary" onclick="clearSignature()">Effacer</button>
                            <button type="button" class="btn btn-success" onclick="saveSignature()">Sauvegarder</button>
                        </div>
                        <div id="signature-image-preview"></div>
                    </div>
                    <button type="submit" class="btn btn-danger">Générer le PDF du bon avec QR & signature</button>
                    <a href="{{ route('admin.validated-requests') }}" class="btn btn-secondary ms-2">Retour aux demandes validées</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- QRCode.js CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    // QR Code
    let qr;
    function generateQR() {
        // Récupérer toutes les infos du bon pour le QR
        const passageNumber = 'PAL-{{ date('Y') }}-{{ str_pad($request->id, 6, '0', STR_PAD_LEFT) }}';
        const operationDatetime = document.getElementById('operation_datetime').value;
        const qrData = {
            passageNumber: passageNumber,
            id: {{ $request->id }},
            client: "{{ $request->user->name }}",
            type: "{{ $request->type }}",
            chauffeur: "{{ $request->driver_name }}",
            immatriculation: "{{ $request->truck_registration }}",
            marchandise: "{{ $request->cargo_type }}",
            poids_volume: "{{ $request->cargo_weight_volume ?? 'Non spécifié' }}",
            date_operation: operationDatetime,
            camion_uid: "BON-{{ $request->id }}-{{ $request->truck_registration }}"
        };
        const text = JSON.stringify(qrData);
        document.getElementById('qrcode').innerHTML = '';
        qr = new QRCode(document.getElementById('qrcode'), {
            text: text,
            width: 180,
            height: 180
        });
        // stocker aussi les données QR pour persistance
        document.getElementById('qr_data').value = text;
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
    document.getElementById('operation_datetime').addEventListener('change', generateQR);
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
<script>
function sendBonByEmail() {
    const form = document.getElementById('pdfForm');
    form.action = "{{ route('admin.send-bon-qr-signature-email', ['id' => $request->id]) }}";
    form.submit();
}
</script>
@endpush
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Constituer le Bon - Port Autonome de Lomé</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Arial', sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 20px; }
        .container { max-width: 1000px; margin: 0 auto; background: white; border-radius: 15px; box-shadow: 0 20px 40px rgba(0,0,0,0.1); overflow: hidden; }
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
        .form-section { background: #f8f9fa; padding: 30px; border-radius: 10px; margin-bottom: 30px; }
        .form-section h3 { color: #1e3c72; margin-bottom: 20px; font-size: 1.3em; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: bold; color: #495057; }
        .form-control { width: 100%; padding: 12px; border: 2px solid #e9ecef; border-radius: 8px; font-size: 16px; transition: border-color 0.3s; }
        .form-control:focus { outline: none; border-color: #1e3c72; }
        .signature-area { border: 2px dashed #1e3c72; border-radius: 10px; padding: 20px; background: white; text-align: center; }
        #signatureCanvas { border: 1px solid #ddd; border-radius: 8px; background: white; cursor: crosshair; margin: 10px auto; display: block; }
        .qr-section { background: #e8f5e8; padding: 25px; border-radius: 10px; text-align: center; margin-bottom: 30px; border: 2px solid #28a745; }
        .qr-section h3 { color: #28a745; margin-bottom: 15px; font-size: 1.3em; }
        .qr-code { background: white; padding: 20px; border-radius: 10px; display: inline-block; margin: 15px 0; border: 2px solid #28a745; }
        .action-buttons { text-align: center; margin-top: 30px; }
        .btn { padding: 15px 30px; border: none; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; margin: 0 10px; transition: all 0.3s; display: inline-flex; align-items: center; text-decoration: none; }
        .btn-success { background: #28a745; color: white; }
        .btn-success:hover { background: #218838; transform: translateY(-2px); }
        .btn:disabled { background: #6c757d; cursor: not-allowed; transform: none; }
        .status-message { text-align: center; margin-top: 20px; padding: 15px; border-radius: 8px; font-weight: bold; }
        .status-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .status-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        @media (max-width: 768px) { .info-grid { grid-template-columns: 1fr; } .header h1 { font-size: 2em; } .content { padding: 20px; } }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">PAL</div>
            <h1>Port Autonome de Lomé</h1>
            <p>Constituer le Bon de {{ ucfirst($request->type) }} - Demande #{{ $request->id }}</p>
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
                </div>
            </div>

            <div class="qr-section">
                <h3>📱 QR Code de numérotation du camion</h3>
                <div class="qr-code">
                    <div id="qrcode"></div>
                    <div style="font-size: 12px; color: #28a745; margin-top: 10px;">
                        Code sécurisé pour comptage automatique
                    </div>
                </div>
                <div style="background: #fff3cd; color: #856404; padding: 15px; border-radius: 8px; margin-top: 15px; border: 1px solid #ffeaa7;">
                    ⚠️ <strong>IMPORTANT :</strong> Scannez ce QR code à l'entrée du port pour confirmer l'arrivée et compter le camion
                </div>
            </div>

            <div class="form-section">
                <h3>✍️ Constituer le bon de passage</h3>
                
                <form id="constituerForm" method="POST" action="{{ route('admin.generate-final-bon', $request->id) }}">
                    @csrf
                    
                    <div class="form-group">
                        <label for="operation_time">🕐 Heure d'opération :</label>
                        <input type="time" 
                               class="form-control" 
                               id="operation_time" 
                               name="operation_time" 
                               value="{{ $request->operation_time ?? old('operation_time', date('H:i')) }}"
                               required>
                    </div>

                    <div class="form-group">
                        <label>✍️ Signature de l'agent :</label>
                        <div class="signature-area">
                            <canvas id="signatureCanvas" width="400" height="150"></canvas>
                            <div style="margin-top: 10px;">
                                <button type="button" class="btn btn-success" onclick="clearSignature()">
                                    🗑️ Effacer la signature
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="action-buttons">
                <button type="submit" form="constituerForm" class="btn btn-success" id="generateBtn" disabled>
                    📄 Générer le bon final
                </button>
            </div>

            <div id="statusMessage" class="status-message" style="display: none;"></div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
    <script>
        let canvas, ctx, isDrawing = false;

        document.addEventListener('DOMContentLoaded', function() {
            const qrData = 'PAL-{{ \Illuminate\Support\Facades\Crypt::encryptString($request->id) }}-{{ date('YmdHis') }}';
            
            QRCode.toCanvas(document.getElementById('qrcode'), qrData, {
                width: 200,
                height: 200,
                margin: 2,
                color: {
                    dark: '#1e3c72',
                    light: '#ffffff'
                }
            }, function (error) {
                if (error) console.error(error);
                console.log('QR Code généré avec succès');
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
            canvas = document.getElementById('signatureCanvas');
            ctx = canvas.getContext('2d');
            
            ctx.strokeStyle = '#1e3c72';
            ctx.lineWidth = 3;
            ctx.lineCap = 'round';
            
            canvas.addEventListener('mousedown', startDrawing);
            canvas.addEventListener('mousemove', draw);
            canvas.addEventListener('mouseup', stopDrawing);
            canvas.addEventListener('mouseout', stopDrawing);
            
            canvas.addEventListener('touchstart', handleTouch);
            canvas.addEventListener('touchmove', handleTouch);
            canvas.addEventListener('touchend', handleTouch);
            
            const operationTimeInput = document.getElementById('operation_time');
            const generateBtn = document.getElementById('generateBtn');
            const statusMessage = document.getElementById('statusMessage');
            
            function checkRequirements() {
                const hasOperationTime = operationTimeInput.value.trim() !== '';
                const hasSignature = !isCanvasEmpty();
                
                if (hasOperationTime && hasSignature) {
                    generateBtn.disabled = false;
                    generateBtn.innerHTML = '📄 Générer le bon final (PDF)';
                    showStatus('✅ Tous les champs sont remplis. Vous pouvez générer le bon.', 'success');
                } else {
                    generateBtn.disabled = true;
                    generateBtn.innerHTML = '⏳ Remplissez tous les champs';
                    
                    let message = '';
                    if (!hasOperationTime && !hasSignature) {
                        message = '⚠️ Veuillez remplir l\'heure d\'opération et signer le document.';
                    } else if (!hasOperationTime) {
                        message = '⚠️ Veuillez remplir l\'heure d\'opération.';
                    } else if (!hasSignature) {
                        message = '⚠️ Veuillez signer le document.';
                    }
                    showStatus(message, 'error');
                }
            }
            
            function isCanvasEmpty() {
                if (!canvas || !ctx) return true;
                try {
                    const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
                    const data = imageData.data;
                    for (let i = 0; i < data.length; i += 4) {
                        if (data[i + 3] !== 0) return false;
                    }
                    return true;
                } catch (error) {
                    return true;
                }
            }
            
            function showStatus(message, type) {
                statusMessage.textContent = message;
                statusMessage.className = `status-message status-${type}`;
                statusMessage.style.display = 'block';
            }
            
            operationTimeInput.addEventListener('input', checkRequirements);
            
            document.getElementById('constituerForm').addEventListener('submit', function(e) {
                if (canvas && !isCanvasEmpty()) {
                    const signatureData = canvas.toDataURL('image/png');
                    const signatureInput = document.createElement('input');
                    signatureInput.type = 'hidden';
                    signatureInput.name = 'admin_signature';
                    signatureInput.value = signatureData;
                    document.getElementById('constituerForm').appendChild(signatureInput);
                    
                    showStatus('🔄 Génération du PDF en cours...', 'success');
                    generateBtn.disabled = true;
                    generateBtn.innerHTML = '⏳ Téléchargement...';
                }
            });
            
            checkRequirements();
        });

        function startDrawing(e) {
            isDrawing = true;
            draw(e);
        }

        function draw(e) {
            if (!isDrawing) return;
            
            e.preventDefault();
            const pos = getPosition(e);
            
            ctx.lineTo(pos.x, pos.y);
            ctx.stroke();
            ctx.beginPath();
            ctx.moveTo(pos.x, pos.y);
            
            setTimeout(checkRequirements, 100);
        }

        function stopDrawing() {
            isDrawing = false;
            ctx.beginPath();
        }

        function getPosition(e) {
            const rect = canvas.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            return { x, y };
        }

        function handleTouch(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const touch = e.touches[0];
            const mouseEvent = new MouseEvent(e.type === 'touchstart' ? 'mousedown' : 
                                            e.type === 'touchmove' ? 'mousemove' : 'mouseup', {
                clientX: touch.clientX,
                clientY: touch.clientY
            });
            
            canvas.dispatchEvent(mouseEvent);
        }

        function clearSignature() {
            if (ctx) {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                checkRequirements();
            }
        }

        function checkRequirements() {
            const operationTimeInput = document.getElementById('operation_time');
            const generateBtn = document.getElementById('generateBtn');
            const statusMessage = document.getElementById('statusMessage');
            
            const hasOperationTime = operationTimeInput.value.trim() !== '';
            const hasSignature = !isCanvasEmpty();
            
            if (hasOperationTime && hasSignature) {
                generateBtn.disabled = false;
                generateBtn.innerHTML = '📄 Générer le bon final (PDF)';
                showStatus('✅ Tous les champs sont remplis. Vous pouvez générer le bon.', 'success');
            } else {
                generateBtn.disabled = true;
                generateBtn.innerHTML = '⏳ Remplissez tous les champs';
                
                let message = '';
                if (!hasOperationTime && !hasSignature) {
                    message = '⚠️ Veuillez remplir l\'heure d\'opération et signer le document.';
                } else if (!hasOperationTime) {
                    message = '⚠️ Veuillez remplir l\'heure d\'opération.';
                } else if (!hasSignature) {
                    message = '⚠️ Veuillez signer le document.';
                }
                showStatus(message, 'error');
            }
        }

        function isCanvasEmpty() {
            if (!canvas || !ctx) return true;
            try {
                const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
                const data = imageData.data;
                for (let i = 0; i < data.length; i += 4) {
                    if (data[i + 3] !== 0) return false;
                }
                return true;
            } catch (error) {
                return true;
            }
        }

        function showStatus(message, type) {
            const statusMessage = document.getElementById('statusMessage');
            statusMessage.textContent = message;
            statusMessage.className = `status-message status-${type}`;
            statusMessage.style.display = 'block';
        }
    </script>
</body>
</html> 
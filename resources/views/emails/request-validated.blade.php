<!-- resources/views/emails/request-validated.blade.php -->
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demande validée</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
        }
        .header {
            background-color: #4a6cf7;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .content {
            padding: 20px;
            background-color: #f9f9f9;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Votre demande a été validée</h1>
        </div>
        
        <div class="content">
            <p>Bonjour {{ $request->user->name }},</p>
            
            <p>Nous avons le plaisir de vous informer que votre demande de bon de <strong>{{ $request->type }}</strong> a été validée par notre administration.</p>
            
            <p><strong>Détails de votre demande:</strong></p>
            <ul>
                <li>Numéro de passage: <strong>{{ $request->passage_number }}</strong></li>
                <li>Chauffeur: {{ $request->driver_name }}</li>
                <li>Immatriculation du camion: {{ $request->truck_registration }}</li>
                <li>Nature de la marchandise: {{ $request->cargo_type }}</li>
                <li>Poids ou volume: {{ $request->cargo_weight_volume }}</li>
                <li>Date de l'opération: {{ $request->operation_date }}</li>
            </ul>
            
            <p>Vous trouverez ci-joint le bon de {{ $request->type }} à présenter lors de votre arrivée au port.</p>
            
            <p>Nous vous remercions de votre confiance et restons à votre disposition pour toute information complémentaire.</p>
            
            <p>Cordialement,<br>L'équipe du Port Maritime</p>
        </div>
        
        <div class="footer">
            <p>Ce message est automatique, merci de ne pas y répondre.</p>
        </div>
    </div>
</body>
</html></html>

</html>
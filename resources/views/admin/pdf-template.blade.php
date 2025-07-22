<!-- resources/views/admin/pdf-template.blade.php -->
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bon de {{ $request->type }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            padding: 0;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .title {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .subtitle {
            font-size: 18px;
            margin-bottom: 20px;
        }
        .passage-number {
            font-size: 20px;
            font-weight: bold;
            text-align: center;
            padding: 10px;
            border: 2px solid #000;
            margin-bottom: 30px;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .info-table th, .info-table td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        .info-table th {
            background-color: #f2f2f2;
            text-align: left;
            width: 40%;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">BON DE {{ strtoupper($request->type) }}</div>
        <div class="subtitle">Port Maritime - Autorisation d'accès</div>
    </div>
    
    <div class="passage-number">
        NUMÉRO DE PASSAGE: {{ $request->passage_number }}
    </div>
    
    <table class="info-table">
        <tr>
            <th>Nom du client</th>
            <td>{{ $request->user->name }}</td>
        </tr>
        <tr>
            <th>Email du client</th>
            <td>{{ $request->user->email }}</td>
        </tr>
        <tr>
            <th>Téléphone du client</th>
            <td>{{ $request->user->phone_number }}</td>
        </tr>
        <tr>
            <th>Nom du chauffeur</th>
            <td>{{ $request->driver_name }}</td>
        </tr>
        <tr>
            <th>Immatriculation du camion</th>
            <td>{{ $request->truck_registration }}</td>
        </tr>
        <tr>
            <th>Nature de la marchandise</th>
            <td>{{ $request->cargo_type }}</td>
        </tr>
        <tr>
            <th>Poids ou volume de la marchandise</th>
            <td>{{ $request->cargo_weight_volume }}</td>
        </tr>
        <tr>
            <th>Date de l'opération</th>
            <td>{{ $request->operation_date }}</td>
        </tr>
        <tr>
            <th>Type d'opération</th>
            <td>{{ ucfirst($request->type) }}</td>
        </tr>
    </table>
    
    {{-- Logo supprimé, remplacement par le nom du port en grand titre --}}
    <div style="width:100%;text-align:center;margin-top:40px;display:block;">
        <span style="font-size:2.2rem;font-weight:bold;letter-spacing:2px;">PORT AUTONOME DE LOMÉ</span>
    </div>
    <div class="footer">
        <p>Ce document est valide uniquement pour la date d'opération indiquée.</p>
        <p>Pour toute question, veuillez contacter l'administration du port.</p>
        <p>Document généré le {{ now()->format('d/m/Y à H:i') }}</p>
    </div>
</body>
</html>

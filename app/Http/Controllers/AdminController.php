<?php

namespace App\Http\Controllers;

use App\Models\PortRequest;
use App\Models\User;
use App\Models\Document;
use App\Mail\RequestValidated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function map()
    {
        // 1. Récupérer des données pour la carte si nécessaire
        $pendingRequests = PortRequest::where('status', 'en_attente')->get();
        $validatedRequests = PortRequest::where('status', 'valide')->get();

        $totalPending = $pendingRequests->count();
        $totalValidated = $validatedRequests->count();

        // 2. Préparer les données pour la vue
        $mapData = [
            'pending' => [],
            'validated' => []
        ];

        // Exemple de données avec coordonnées pour Adakpamé
        foreach ($pendingRequests as $request) {
            $mapData['pending'][] = [
                'id' => $request->id,
                'driver_name' => $request->driver_name,
                'truck_registration' => $request->truck_registration,
                'type' => $request->type,
                'status' => $request->status,
                'coordinates' => [6.1437, 1.2360] // Coordonnées d'Adakpamé
            ];
        }

        foreach ($validatedRequests as $request) {
            $mapData['validated'][] = [
                'id' => $request->id,
                'driver_name' => $request->driver_name,
                'truck_registration' => $request->truck_registration,
                'type' => $request->type,
                'status' => $request->status,
                'coordinates' => [6.1437, 1.2360] // Coordonnées d'Adakpamé
            ];
        }

        // 3. Passer les données à la vue
        return view('admin.map', compact('mapData', 'totalPending', 'totalValidated'));
    }
    public function dashboard()
    {
        $pendingRequests = PortRequest::where('status', 'pending')->count();
        $validatedRequests = PortRequest::where('status', 'validated')->count();
        
        // Statistiques par mois
        $monthlyStats = PortRequest::where('status', 'validated')
            ->whereYear('created_at', Carbon::now()->year)
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('count', 'month')
            ->toArray();
            
        return view('admin.dashboard', compact('pendingRequests', 'validatedRequests', 'monthlyStats'));
    }

    public function pendingRequests()
    {
        $requests = PortRequest::with('user', 'documents')
            ->where('status', 'pending')
            ->latest()
            ->paginate(10);
            
        return view('admin.pending-requests', compact('requests'));
    }

    public function validatedRequests()
    {
        $requests = PortRequest::with('user', 'documents')
            ->where('status', 'validated')
            ->latest()
            ->paginate(10);
            
        return view('admin.validated-requests', compact('requests'));
    }

    public function showRequest($id)
    {
        $request = PortRequest::with('user', 'documents')->findOrFail($id);
        return view('admin.show-request', compact('request'));
    }

    public function validateRequest($id)
    {
        $request = PortRequest::findOrFail($id);
        $request->status = 'validated';
        $request->save();
        
        return redirect()->route('admin.pending-requests')->with('success', 'Demande validée avec succès');
    }

    public function generatePdf($id)
    {
        $request = PortRequest::with('user')->findOrFail($id);
        
        // Générer un numéro de passage unique
        $passageNumber = 'P' . now()->format('Ymd') . $request->id;
        $request->passage_number = $passageNumber;
        $request->save();
        
        $pdf = Pdf::loadView('admin.pdf-template', compact('request'));
        
        // Envoyer le PDF par e-mail avec gestion d'erreur
        try {
            Mail::to($request->user->email)->send(new RequestValidated($request, $pdf));
        } catch (\Exception $e) {
            // Log l'erreur mais ne pas faire échouer la génération du PDF
            Log::error('Erreur envoi email: ' . $e->getMessage());
        }
        
        return $pdf->download('bon_' . $request->type . '_' . $passageNumber . '.pdf');
    }
    
    public function statistics(Request $request)
    {
        try {
            // Statistiques générales
            $totalRequests = PortRequest::count();
            $pendingRequests = PortRequest::where('status', 'pending')->count();
            $validatedRequests = PortRequest::where('status', 'validated')->count();
            

            
            // Statistiques par type
            $typeStats = [
                'chargement' => PortRequest::where('type', 'chargement')->count(),
                'dechargement' => PortRequest::where('type', 'dechargement')->count(),
            ];
            
            // Top clients
            $topClients = User::withCount(['requests' => function($query) {
                $query->where('status', 'validated');
            }])
            ->whereHas('requests', function($query) {
                $query->where('status', 'validated');
            })
            ->orderBy('requests_count', 'desc')
            ->limit(5)
            ->get();
            
            // Statistiques du parking
            $parkingStats = [
                'total' => PortRequest::whereNotNull('parking_entry_time')->count(),
                'in_parking' => PortRequest::whereNotNull('parking_entry_time')
                    ->whereNull('parking_exit_time')
                    ->count(),
                'exited' => PortRequest::whereNotNull('parking_exit_time')->count(),
            ];
            
            // Calculer la moyenne par jour pour le parking
            $parkingAvgPerDay = PortRequest::whereNotNull('parking_entry_time')
                ->where('parking_entry_time', '>=', now()->subDays(30))
                ->count() / 30;
            $parkingStats['avg_per_day'] = round($parkingAvgPerDay, 1);
            
            // Données quotidiennes pour le parking (7 derniers jours)
            $parkingDailyStats = collect();
            for ($i = 6; $i >= 0; $i--) {
                $date = now()->subDays($i);
                $parkingDailyStats->push([
                    'date' => $date->format('d/m'),
                    'in_parking' => PortRequest::whereNotNull('parking_entry_time')
                        ->whereNull('parking_exit_time')
                        ->whereDate('parking_entry_time', $date)
                        ->count(),
                    'exited' => PortRequest::whereNotNull('parking_exit_time')
                        ->whereDate('parking_exit_time', $date)
                        ->count(),
                ]);
            }
            
            // Top 5 des camions les plus actifs au parking
            $topTrucks = PortRequest::select('truck_registration', 'driver_name')
                ->selectRaw('COUNT(*) as total_visits')
                ->selectRaw('COUNT(parking_exit_time) as total_exits')
                ->whereNotNull('parking_entry_time')
                ->groupBy('truck_registration', 'driver_name')
                ->orderBy('total_visits', 'desc')
                ->limit(5)
                ->get()
                ->map(function($truck) {
                    // Récupérer les détails des entrées et sorties
                    $entries = PortRequest::where('truck_registration', $truck->truck_registration)
                        ->whereNotNull('parking_entry_time')
                        ->select('parking_entry_time', 'parking_exit_time', 'driver_name')
                        ->orderBy('parking_entry_time', 'desc')
                        ->limit(10) // Limiter à 10 dernières visites
                        ->get()
                        ->map(function($entry) {
                            return [
                                'entry_time' => $entry->parking_entry_time ? $entry->parking_entry_time->format('d/m/Y H:i') : null,
                                'exit_time' => $entry->parking_exit_time ? $entry->parking_exit_time->format('d/m/Y H:i') : null,
                                'duration' => $entry->parking_entry_time && $entry->parking_exit_time 
                                    ? $entry->parking_entry_time->diffInHours($entry->parking_exit_time) . 'h' 
                                    : 'En cours',
                                'driver_name' => $entry->driver_name
                            ];
                        });
                    
                    return [
                        'truck_registration' => $truck->truck_registration,
                        'driver_name' => $truck->driver_name,
                        'total_visits' => $truck->total_visits,
                        'total_exits' => $truck->total_exits,
                        'current_status' => $truck->total_visits > $truck->total_exits ? 'Au parking' : 'Sorti',
                        'entries' => $entries
                    ];
                });
            
            // Activité récente
            $recentActivity = PortRequest::with('user')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();
            
            // Statistiques quotidiennes (30 derniers jours)
            $dailyStats = collect();
            for ($i = 29; $i >= 0; $i--) {
                $date = now()->subDays($i)->format('Y-m-d');
                $dayRequests = PortRequest::whereDate('created_at', $date)->get();
                
                $dailyStats->push([
                    'date' => now()->subDays($i)->format('d/m'),
                    'chargement_pending' => $dayRequests->where('type', 'chargement')->where('status', 'pending')->count(),
                    'chargement_validated' => $dayRequests->where('type', 'chargement')->where('status', 'validated')->count(),
                    'dechargement_pending' => $dayRequests->where('type', 'dechargement')->where('status', 'pending')->count(),
                    'dechargement_validated' => $dayRequests->where('type', 'dechargement')->where('status', 'validated')->count(),
                ]);
            }
            
            return view('admin.statistics', compact(
                'totalRequests', 'pendingRequests', 'validatedRequests', 
                'typeStats', 'topClients', 
                'parkingStats', 'parkingDailyStats', 'topTrucks', 'recentActivity', 'dailyStats'
            ));
            
        } catch (\Exception $e) {
            Log::error('Erreur dans les statistiques: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Erreur lors du chargement des statistiques.');
        }
    }

    public function getParkingStatsByMonth(Request $request)
    {
        try {
            $month = $request->get('month', now()->format('Y-m'));
            $date = Carbon::createFromFormat('Y-m', $month);
            
            // Statistiques du mois sélectionné
            $monthStats = [
                'total' => PortRequest::whereNotNull('parking_entry_time')
                    ->whereYear('parking_entry_time', $date->year)
                    ->whereMonth('parking_entry_time', $date->month)
                    ->count(),
                'in_parking' => PortRequest::whereNotNull('parking_entry_time')
                    ->whereNull('parking_exit_time')
                    ->whereYear('parking_entry_time', $date->year)
                    ->whereMonth('parking_entry_time', $date->month)
                    ->count(),
                'exited' => PortRequest::whereNotNull('parking_exit_time')
                    ->whereYear('parking_exit_time', $date->year)
                    ->whereMonth('parking_exit_time', $date->month)
                    ->count(),
            ];
            
            // Calculer la moyenne par jour
            $daysInMonth = $date->daysInMonth;
            $monthStats['avg_per_day'] = $daysInMonth > 0 ? round($monthStats['total'] / $daysInMonth, 1) : 0;
            
            // Données quotidiennes pour le mois
            $dailyData = collect();
            for ($day = 1; $day <= $daysInMonth; $day++) {
                $currentDate = $date->copy()->day($day);
                
                $dailyData->push([
                    'date' => $currentDate->format('d/m'),
                    'in_parking' => PortRequest::whereNotNull('parking_entry_time')
                        ->whereNull('parking_exit_time')
                        ->whereDate('parking_entry_time', $currentDate)
                        ->count(),
                    'exited' => PortRequest::whereNotNull('parking_exit_time')
                        ->whereDate('parking_exit_time', $currentDate)
                        ->count(),
                ]);
            }
            
            $monthStats['daily_data'] = $dailyData;
            
            return response()->json([
                'success' => true,
                'data' => $monthStats
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération des stats parking: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des données'
            ], 500);
        }
    }

    public function sendPdfByEmail($id)
    {
        $request = \App\Models\PortRequest::findOrFail($id);
        $client = $request->user;

        // Générer le PDF
        $pdf = Pdf::loadView('admin.pdf-template', compact('request'));

        try {
            // Envoi du mail avec le PDF en pièce jointe
            Mail::to($client->email)->send(new RequestValidated($request, $pdf));
            return back()->with('success', 'Le PDF a bien été envoyé au client.');
        } catch (\Exception $e) {
            return back()->with('error', "Erreur lors de l'envoi de l'email : " . $e->getMessage());
        }
    }

    /**
     * Afficher la page "Constituer le bon"
     */
    public function constituerBon($id)
    {
        try {
            $request = PortRequest::with('user')->findOrFail($id);
            
            // Vérifier que la demande est validée
            if ($request->status !== 'validated') {
                return redirect()->back()->with('error', 'Cette demande n\'est pas validée.');
            }
            
            return view('admin.constituer-bon', compact('request'));
            
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'affichage de la page constituer bon: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Erreur lors du chargement de la page.');
        }
    }



    public function generateBonFinalSimple(Request $request, $id)
    {
        try {
            $portRequest = PortRequest::with('user')->findOrFail($id);
            
            // Valider les données avec gestion d'erreur plus souple
            $request->validate([
                'operation_datetime' => 'required|date',
                'signature' => 'required|string|min:50' // Réduire la taille minimale
            ]);

            // Générer le numéro de passage automatique
            $passageNumber = 'PAL-' . date('Y') . '-' . str_pad($portRequest->id, 6, '0', STR_PAD_LEFT);
            
            // Générer les données QR code
            $qrData = [
                'requestId' => $portRequest->id,
                'passageNumber' => $passageNumber,
                'truckRegistration' => $portRequest->truck_registration,
                'driverName' => $portRequest->driver_name,
                'type' => $portRequest->type,
                'timestamp' => time()
            ];
            
            $qrCodeData = json_encode($qrData);
            $qrCodeUrl = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($qrCodeData);

            // Préparer les données pour le template
            $data = [
                'request' => $portRequest,
                'passageNumber' => $passageNumber,
                'operation_datetime' => $request->operation_datetime,
                'signature' => $request->signature,
                'qr_code_data' => $qrData,
                'qr_code_url' => $qrCodeUrl,
                'gd_available' => extension_loaded('gd') // Utiliser la vraie disponibilité de GD
            ];

            // Générer le HTML
            $html = view('admin.bon-final-simple', compact('data'))->render();

            // Configuration DomPDF avec gestion de GD
            $options = new \Dompdf\Options();
            $options->set('isHtml5ParserEnabled', true);
            $options->set('isPhpEnabled', false);
            $options->set('isRemoteEnabled', true);
            $options->set('defaultFont', 'Arial');

            // Gestion de l'extension GD
            if (extension_loaded('gd')) {
                $options->set('isImageEnabled', true);
                \Log::info('Extension GD disponible, traitement d\'images activé');
            } else {
                $options->set('isImageEnabled', false);
                \Log::info('Extension GD non disponible, désactivation du traitement d\'images');
            }
            
            $dompdf = new \Dompdf\Dompdf($options);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            // Générer le nom du fichier
            $filename = 'bon_passage_' . $passageNumber . '_' . date('Y-m-d_H-i-s') . '.pdf';

            // Retourner le PDF avec headers appropriés
            return response($dompdf->output(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                'Content-Length' => strlen($dompdf->output()),
                'Cache-Control' => 'no-cache, must-revalidate',
                'Pragma' => 'no-cache'
            ]);

        } catch (\Exception $e) {
            \Log::error('Erreur génération PDF: ' . $e->getMessage());
            \Log::error('Fichier: ' . $e->getFile() . ' Ligne: ' . $e->getLine());
            
            return back()->with('error', 'Erreur lors de la génération du PDF: ' . $e->getMessage());
        }
    }

    /**
     * Afficher la page de scan QR code
     */
    public function scanQr()
    {
        return view('admin.scan-qr');
    }

    /**
     * Confirmer l'arrivée d'un camion via QR code
     */
    public function confirmArrival(Request $request)
    {
        try {
            $request->validate([
                'requestId' => 'required|integer',
                'qrData' => 'required|array'
            ]);

            $portRequest = PortRequest::findOrFail($request->requestId);
            
            // Vérifier que le camion n'est pas déjà dans le parking
            if ($portRequest->parking_status === 'in_parking') {
                return response()->json([
                    'success' => false,
                    'message' => 'Ce camion est déjà dans le parking.'
                ]);
            }

            // Mettre à jour le statut du parking
            $portRequest->update([
                'parking_status' => 'in_parking',
                'arrival_time' => now(),
                'qr_code_data' => json_encode($request->qrData)
            ]);

            Log::info('Arrivée confirmée pour la demande ' . $portRequest->id);

            return response()->json([
                'success' => true,
                'message' => 'Arrivée confirmée avec succès'
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur lors de la confirmation d\'arrivée: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la confirmation: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtenir l'historique des scans
     */
    public function getScanHistory()
    {
        try {
            $recentScans = PortRequest::whereNotNull('arrival_time')
                ->orderBy('arrival_time', 'desc')
                ->take(10)
                ->get()
                ->map(function ($request) {
                    return [
                        'time' => $request->arrival_time->format('H:i'),
                        'truck' => $request->truck_registration,
                        'driver' => $request->driver_name
                    ];
                });

            return response()->json([
                'success' => true,
                'scans' => $recentScans
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération de l\'historique: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération de l\'historique'
            ], 500);
        }
    }

    public function showBonHtml($id)
    {
        try {
            $portRequest = PortRequest::with('user')->findOrFail($id);
            
            // Générer le QR code
            $qrCodeData = 'PAL-' . \Illuminate\Support\Facades\Crypt::encryptString($portRequest->id) . '-' . date('YmdHis');
            
            // Générer l'image QR via API
            $qrCodeUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . urlencode($qrCodeData) . '&color=1e3c72&bgcolor=ffffff&format=png';
            
            $context = stream_context_create([
                'http' => [
                    'timeout' => 10,
                    'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
                ]
            ]);
            
            $qrCodeImage = @file_get_contents($qrCodeUrl, false, $context);
            $qrCodeBase64 = $qrCodeImage !== false ? base64_encode($qrCodeImage) : null;
            
            return view('admin.bon-html-new', [
                'request' => $portRequest,
                'qrCodeData' => $qrCodeData,
                'qrCodeBase64' => $qrCodeBase64,
                'signatureBase64' => null, // La signature sera ajoutée lors de la génération
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'affichage du bon HTML: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Erreur lors de l\'affichage du bon. Veuillez réessayer.');
        }
    }

    /**
     * Générer un bon de passage PDF (nouvelle version)
     */
    public function generateBonPdfNew($id)
    {
        try {
            $portRequest = PortRequest::with('user')->findOrFail($id);
            
            // Générer le QR code
            $qrCodeData = 'PAL-' . \Illuminate\Support\Facades\Crypt::encryptString($portRequest->id) . '-' . date('YmdHis');
            
            // Générer l'image QR via API
            $qrCodeUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . urlencode($qrCodeData) . '&color=1e3c72&bgcolor=ffffff&format=png';
            
            $context = stream_context_create([
                'http' => [
                    'timeout' => 10,
                    'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
                ]
            ]);
            
            $qrCodeImage = @file_get_contents($qrCodeUrl, false, $context);
            $qrCodeBase64 = $qrCodeImage !== false ? base64_encode($qrCodeImage) : null;
            
            // Générer le PDF
            $pdf = Pdf::loadView('admin.bon-pdf-new', [
                'request' => $portRequest,
                'qrCodeData' => $qrCodeData,
                'qrCodeBase64' => $qrCodeBase64,
                'signatureBase64' => null,
            ]);
            
            // Configurer le PDF
            $pdf->setPaper('A4', 'portrait');
            $pdf->setOptions([
                'isImageEnabled' => true,
                'isRemoteEnabled' => true,
                'isHtml5ParserEnabled' => true,
                'isFontSubsettingEnabled' => true,
            ]);
            
            // Générer le nom du fichier
            $fileName = 'bon_passage_' . $portRequest->id . '_' . date('Y-m-d_H-i-s') . '.pdf';
            
            return $pdf->download($fileName);
            
        } catch (\Exception $e) {
            Log::error('Erreur lors de la génération du PDF: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Erreur lors de la génération du PDF. Veuillez réessayer.');
        }
    }

    /**
     * Générer le bon final PDF avec images QR et signature
     */
    public function generateBonFinal(Request $request, $id)
    {
        try {
            $portRequest = PortRequest::with('user')->findOrFail($id);
            
            // Valider les données
            $request->validate([
                'operation_datetime' => 'required|date',
                'signature' => 'required|string|min:50'
            ]);

            // Générer le numéro de passage
            $passageNumber = 'PAL-' . date('Y') . '-' . str_pad($portRequest->id, 6, '0', STR_PAD_LEFT);
            
            // Générer les données QR code
            $qrData = [
                'requestId' => $portRequest->id,
                'passageNumber' => $passageNumber,
                'truckRegistration' => $portRequest->truck_registration,
                'driverName' => $portRequest->driver_name,
                'type' => $portRequest->type,
                'timestamp' => time()
            ];
            
            $qrCodeData = json_encode($qrData);
            $qrCodeUrl = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($qrCodeData);

            // Préparer les données pour le template
            $data = [
                'request' => $portRequest,
                'passageNumber' => $passageNumber,
                'operation_datetime' => $request->operation_datetime,
                'signature' => $request->signature, // Vraie signature électronique
                'qr_code_data' => $qrData,
                'qr_code_url' => $qrCodeUrl, // Vrai QR code
                'gd_available' => extension_loaded('gd')
            ];

            // Générer le HTML avec vraies images
            $html = '
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; margin: 20px; }
                    .header { text-align: center; margin-bottom: 30px; }
                    .title { font-size: 24px; font-weight: bold; color: #1e3c72; }
                    .section { margin: 20px 0; }
                    .label { font-weight: bold; color: #333; }
                    .value { margin-left: 10px; }
                    .qr-image { text-align: center; margin: 20px 0; }
                    .signature-image { text-align: center; margin: 20px 0; }
                    .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
                </style>
            </head>
            <body>
                <div class="header">
                    <div class="title">PORT AUTONOME DE LOMÉ</div>
                    <div>BON DE PASSAGE FINAL</div>
                    <div style="font-size: 14px; color: #666;">Numéro: ' . $passageNumber . '</div>
                </div>
                
                <div class="info-grid">
                    <div class="section">
                        <div class="label">Numéro de demande:</div>
                        <div class="value">' . $portRequest->id . '</div>
                    </div>
                    
                    <div class="section">
                        <div class="label">Type d\'opération:</div>
                        <div class="value">' . ucfirst($portRequest->type) . '</div>
                    </div>
                    
                    <div class="section">
                        <div class="label">Camion:</div>
                        <div class="value">' . $portRequest->truck_registration . '</div>
                    </div>
                    
                    <div class="section">
                        <div class="label">Chauffeur:</div>
                        <div class="value">' . $portRequest->driver_name . '</div>
                    </div>
                    
                    <div class="section">
                        <div class="label">Marchandise:</div>
                        <div class="value">' . $portRequest->cargo_type . '</div>
                    </div>
                    
                    <div class="section">
                        <div class="label">Date d\'opération:</div>
                        <div class="value">' . $request->operation_datetime . '</div>
                    </div>
                </div>
                
                <div class="qr-image">
                    <div class="label">QR Code d\'identification:</div>
                    <img src="' . $qrCodeUrl . '" alt="QR Code" style="width: 150px; height: 150px; border: 1px solid #ccc;">
                </div>
                
                <div class="signature-image">
                    <div class="label">Signature électronique:</div>
                    <img src="' . $request->signature . '" alt="Signature" style="max-width: 200px; max-height: 80px; border: 1px solid #ccc;">
                </div>
                
                <div class="section" style="text-align: center; margin-top: 40px; border-top: 1px solid #ccc; padding-top: 20px;">
                    <strong>DOCUMENT OFFICIEL</strong><br>
                    <small>Généré le ' . now()->format('d/m/Y H:i:s') . ' par le système PAL</small>
                </div>
            </body>
            </html>';

            // Configuration DomPDF avec support des images
            $options = new \Dompdf\Options();
            $options->set('isHtml5ParserEnabled', true);
            $options->set('isPhpEnabled', false);
            $options->set('isRemoteEnabled', true); // Permettre les images externes
            $options->set('defaultFont', 'Arial');
            $options->set('isImageEnabled', extension_loaded('gd'));

            $dompdf = new \Dompdf\Dompdf($options);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            // Générer le nom du fichier
            $filename = 'bon_final_' . $portRequest->id . '_' . date('Y-m-d_H-i-s') . '.pdf';

            // Retourner le PDF avec headers appropriés
            $response = response($dompdf->output(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                'Content-Length' => strlen($dompdf->output()),
                'Cache-Control' => 'no-cache, must-revalidate',
                'Pragma' => 'no-cache'
            ]);

            // Retourner le PDF avec headers appropriés
            $response = response($dompdf->output(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                'Content-Length' => strlen($dompdf->output()),
                'Cache-Control' => 'no-cache, must-revalidate',
                'Pragma' => 'no-cache'
            ]);

            // Ajouter un message de succès
            session()->flash('pdf_success', 'PDF généré avec succès ! Le téléchargement a commencé.');

            return $response;

        } catch (\Exception $e) {
            \Log::error('Erreur génération PDF: ' . $e->getMessage());
            return back()->with('pdf_error', 'Erreur lors de la génération du PDF: ' . $e->getMessage());
        }
    }

    /**
     * Génère un PDF de test avec infos, QR code et signature électronique (images base64)
     */
    public function generateTestPdfQrSignature(Request $request)
    {
        $info = $request->input('info');
        $qrImage = $request->input('qr_image');
        $signatureImage = $request->input('signature_image');
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.test-pdf-qr-signature-pdf', [
            'info' => $info,
            'qrImage' => $qrImage,
            'signatureImage' => $signatureImage,
        ]);
        return $pdf->download('test-pdf-qr-signature.pdf');
    }

    /**
     * Génère le PDF du bon avec QR code et signature électronique (images base64)
     */
    public function generateBonPdfQrSignature(Request $request, $id)
    {
        $portRequest = PortRequest::with('user')->findOrFail($id);
        $info = $request->input('info');
        $qrImage = $request->input('qr_image');
        $qrDataJson = $request->input('qr_data');
        $signatureImage = $request->input('signature_image');
        $signerName = $request->input('signer_name');
        $operationDatetime = $request->input('operation_datetime');

        // Générer ou réutiliser le numéro de passage et PERSISTE
        $passageNumber = $portRequest->passage_number ?: ('PAL-' . date('Y') . '-' . str_pad($portRequest->id, 6, '0', STR_PAD_LEFT));
        $portRequest->passage_number = $passageNumber;
        if (!empty($signatureImage)) {
            $portRequest->admin_signature = $signatureImage;
        }
        if (!empty($qrDataJson)) {
            $portRequest->qr_code_data = $qrDataJson;
        }
        if (!empty($operationDatetime)) {
            try {
                $dt = Carbon::parse($operationDatetime);
                $portRequest->operation_date = $dt->toDateString();
                $portRequest->operation_time = $dt->format('H:i:s');
            } catch (\Exception $e) {}
        }
        $portRequest->save();

        $pdf = Pdf::loadView('admin.bon-pdf-qr-signature', [
            'request' => $portRequest,
            'info' => $info,
            'qrImage' => $qrImage,
            'signatureImage' => $signatureImage,
            'signerName' => $signerName,
            'passageNumber' => $passageNumber,
            'operationDatetime' => $operationDatetime,
        ]);
        // Activer PHP inline, HTML5 parser, et accès remote
        $pdf->setOption('isPhpEnabled', true);
        $pdf->setOption('isHtml5ParserEnabled', true);
        $pdf->setOption('isRemoteEnabled', true);

        return $pdf->download('bon-qr-signature-' . $portRequest->id . '.pdf');
    }

    /**
     * Envoie le nouveau bon PDF (avec QR et signature) par email au client
     */
    public function sendBonQrSignatureByEmail(Request $request, $id)
    {
        $portRequest = \App\Models\PortRequest::with('user')->findOrFail($id);
        $info = $request->input('info');
        $qrImage = $request->input('qr_image') ?: null;
        $signatureImage = $request->input('signature_image') ?: null;
        $signerName = $request->input('signer_name') ?: (auth()->user()->name ?? 'Agent');
        $operationDatetime = $request->input('operation_datetime') ?: ($portRequest->operation_date ? ($portRequest->operation_date . ' ' . ($portRequest->operation_time ?? '')) : null);

        // Passage number persistant
        $passageNumber = $portRequest->passage_number ?: ('PAL-' . date('Y') . '-' . str_pad($portRequest->id, 6, '0', STR_PAD_LEFT));
        if (!$portRequest->passage_number) {
            $portRequest->passage_number = $passageNumber;
            $portRequest->save();
        }

        // Fallback QR depuis données stockées
        $qrDataJson = $request->input('qr_data') ?: $portRequest->qr_code_data;
        if (!$qrImage && $qrDataJson) {
            try {
                $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . urlencode($qrDataJson);
                $img = @file_get_contents($qrUrl);
                if ($img !== false) {
                    $qrImage = 'data:image/png;base64,' . base64_encode($img);
                }
            } catch (\Exception $e) {}
        }
        if (!$signatureImage && !empty($portRequest->admin_signature)) {
            $signatureImage = $portRequest->admin_signature;
        }

        $pdf = Pdf::loadView('admin.bon-pdf-qr-signature', [
            'request' => $portRequest,
            'info' => $info,
            'qrImage' => $qrImage,
            'signatureImage' => $signatureImage,
            'signerName' => $signerName,
            'passageNumber' => $passageNumber,
            'operationDatetime' => $operationDatetime,
        ]);
        $pdf->setOption('isPhpEnabled', true);
        $pdf->setOption('isHtml5ParserEnabled', true);
        $pdf->setOption('isRemoteEnabled', true);

        try {
            \Mail::to($portRequest->user->email)->send(new \App\Mail\RequestValidated($portRequest, $pdf));
            return back()->with('success', 'Le nouveau bon PDF a bien été envoyé au client.');
        } catch (\Exception $e) {
            return back()->with('error', "Erreur lors de l'envoi de l'email : " . $e->getMessage());
        }
    }

    public function testEmailQrSignature(Request $request)
    {
        $email = $request->input('email');
        $qrImage = $request->input('qr_image');
        $signatureImage = $request->input('signature_image');
        $signerName = $request->input('signer_name');

        // Créer des données de test pour le bon
        $testRequest = new \stdClass();
        $testRequest->id = "TEST-001";
        $testRequest->user = new \stdClass();
        $testRequest->user->name = "Client Test";
        $testRequest->user->email = $email;
        $testRequest->type = "dechargement";
        $testRequest->driver_name = "Chauffeur Test";
        $testRequest->truck_registration = "TG-TEST-123";
        $testRequest->cargo_type = "Marchandise Test";
        $testRequest->cargo_weight_volume = "25 TONNES";
        $testRequest->operation_date = "2025-08-06";
        $testRequest->created_at = now();

        // Générer le numéro de passage
        $passageNumber = 'PAL-' . date('Y') . '-TEST001';
        $operationDatetime = '2025-08-06 10:00';

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.bon-pdf-qr-signature', [
            'request' => $testRequest,
            'info' => "Test d'envoi par email",
            'qrImage' => $qrImage,
            'signatureImage' => $signatureImage,
            'signerName' => $signerName,
            'passageNumber' => $passageNumber,
            'operationDatetime' => $operationDatetime,
        ]);

        // Activer les options DomPDF
        $pdf->setOption('isPhpEnabled', true);
        $pdf->setOption('isHtml5ParserEnabled', true);
        $pdf->setOption('isRemoteEnabled', true);

        try {
            \Mail::to($email)->send(new \App\Mail\RequestValidated($testRequest, $pdf));
            return back()->with('success', 'Le bon PDF de test a été envoyé par email avec succès à ' . $email . ' !');
        } catch (\Exception $e) {
            \Log::error('Erreur envoi email test QR+Signature: ' . $e->getMessage());
            return back()->with('error', 'Erreur lors de l\'envoi du bon PDF par email: ' . $e->getMessage());
        }
    }
}
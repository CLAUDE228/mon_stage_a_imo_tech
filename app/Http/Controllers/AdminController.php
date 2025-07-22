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
    
    public function statistics()
    {
        // Statistiques générales
        $totalRequests = PortRequest::count();
        $pendingRequests = PortRequest::where('status', 'pending')->count();
        $validatedRequests = PortRequest::where('status', 'validated')->count();
        
        // Calculer la moyenne par jour (30 derniers jours)
        $averagePerDay = $totalRequests > 0 ? round($totalRequests / 30, 1) : 0;
        
        // Statistiques quotidiennes des 30 derniers jours pour chaque type et statut
        $dailyStats = collect();
        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $chargement_pending = PortRequest::whereDate('created_at', $date)
                ->where('type', 'chargement')->where('status', 'pending')->count();
            $chargement_validated = PortRequest::whereDate('created_at', $date)
                ->where('type', 'chargement')->where('status', 'validated')->count();
            $dechargement_pending = PortRequest::whereDate('created_at', $date)
                ->where('type', 'dechargement')->where('status', 'pending')->count();
            $dechargement_validated = PortRequest::whereDate('created_at', $date)
                ->where('type', 'dechargement')->where('status', 'validated')->count();
            $dailyStats->push([
                'date' => $date->format('d/m'),
                'chargement_pending' => $chargement_pending,
                'chargement_validated' => $chargement_validated,
                'dechargement_pending' => $dechargement_pending,
                'dechargement_validated' => $dechargement_validated,
            ]);
        }
        
        // Statistiques par type
        $typeStats = [
            'chargement' => PortRequest::where('type', 'chargement')->count(),
            'dechargement' => PortRequest::where('type', 'dechargement')->count()
        ];
        
        // Top 5 des clients
        $topClients = User::where('role', 'client')
            ->withCount(['requests as request_count' => function($query) {
                $query->where('status', 'validated');
            }])
            ->having('request_count', '>', 0)
            ->orderBy('request_count', 'desc')
            ->limit(5)
            ->get();
        
        // Activité récente
        $recentActivity = PortRequest::with('user')
            ->latest()
            ->limit(10)
            ->get();
        
        return view('admin.statistics', compact(
            'totalRequests',
            'pendingRequests', 
            'validatedRequests',
            'averagePerDay',
            'dailyStats',
            'typeStats',
            'topClients',
            'recentActivity'
        ));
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
}
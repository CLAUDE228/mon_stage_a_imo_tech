<?php

namespace App\Http\Controllers;

use App\Models\PortRequest;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ClientController extends Controller
{
    public function dashboard()
    {
        $userId = auth()->id();
        if (!$userId) {
            return redirect('/login');
        }
        
        $requests = PortRequest::where('user_id', $userId)->get();
        return view('client.dashboard', compact('requests'));
    }

    public function createLoadingForm()
    {
        return view('client.create-request', ['type' => 'chargement']);
    }

    public function createUnloadingForm()
    {
        return view('client.create-request', ['type' => 'dechargement']);
    }

    public function storeRequest(Request $request)
    {
        // Log de debug pour vérifier si la méthode est appelée
        \Log::info('=== DÉBUT storeRequest ===');
        \Log::info('Méthode HTTP: ' . $request->method());
        \Log::info('URL: ' . $request->url());
        \Log::info('Données reçues:', $request->all());
        
        $userId = auth()->id();
        \Log::info('User ID: ' . ($userId ?: 'Non connecté'));
        
        if (!$userId) {
            \Log::warning('Utilisateur non connecté, redirection vers auth');
            return redirect()->route('auth')->with('error', 'Vous devez être connecté pour soumettre une demande.');
        }

        try {
            // Validation adaptée aux colonnes de la table requests (sans observations et passage_number)
            $validated = $request->validate([
                'driver_name' => 'required|string|max:255',
                'truck_registration' => [
                    'required',
                    'string',
                    'max:255',
                    'regex:/^TG-\d{4}-[A-Z]{2}$/'
                ],
                'cargo_type' => [
                    'required',
                    'string',
                    'max:255',
                    'regex:/^[A-Za-zÀ-ÿ\s\-]+$/u'
                ],
                'cargo_weight_volume' => [
                    'nullable',
                    'string',
                    'max:255',
                    'regex:/^$|^\d+(\.\d+)?\s?(tonnes?|m³|conteneurs?)$/i'
                ],
                'operation_date' => 'required|date|after_or_equal:today',
                'operation_time' => 'required|string|max:10',
                'type' => 'required|in:chargement,dechargement',
                'documents' => 'nullable|array',
                'documents.*' => 'nullable|file|mimes:pdf|max:2048',
            ], [
                'driver_name.required' => 'Le nom du chauffeur est requis.',
                'truck_registration.required' => 'L\'immatriculation du camion est requise.',
                'truck_registration.regex' => 'Le format de l\'immatriculation doit être TG-1234-AB.',
                'cargo_type.required' => 'La nature de la marchandise est requise.',
                'cargo_type.regex' => 'La nature de la marchandise ne doit contenir que des lettres, espaces ou tirets.',
                'cargo_weight_volume.regex' => 'Le poids/volume doit être du type "20 tonnes", "40 m³" ou "2 conteneurs".',
                'operation_date.required' => 'La date de l\'opération est requise.',
                'operation_date.after_or_equal' => 'La date de l\'opération doit être aujourd\'hui ou une date future.',
                'operation_time.required' => 'L\'heure de l\'opération est requise.',
                'type.required' => 'Le type d\'opération est requis.',
                'type.in' => 'Le type d\'opération doit être "chargement" ou "dechargement".',
                'documents.*.mimes' => 'Les documents doivent être au format PDF.',
                'documents.*.max' => 'Chaque document ne doit pas dépasser 2Mo.',
            ]);

            // Log pour debug
            \Log::info('Données validées:', $validated);

            // Créer la demande avec les champs exacts de la table (sans observations et passage_number)
            $portRequest = PortRequest::create([
                'user_id' => $userId,
                'driver_name' => $validated['driver_name'],
                'truck_registration' => $validated['truck_registration'],
                'cargo_type' => $validated['cargo_type'],
                'cargo_weight_volume' => $validated['cargo_weight_volume'] ?? null,
                'operation_date' => $validated['operation_date'],
                'operation_time' => $validated['operation_time'],
                'type' => $validated['type'],
                'status' => 'pending', // corrigé pour correspondre à la base
            ]);

            // Log pour debug
            \Log::info('Demande créée avec succès:', ['id' => $portRequest->id, 'type' => $portRequest->type]);

            // Gestion des documents
            $documentsCount = 0;
            if ($request->hasFile('documents')) {
                foreach ($request->file('documents') as $file) {
                    if ($file->isValid()) {
                        $path = $file->store('documents', 'public');
                        Document::create([
                            'request_id' => $portRequest->id,
                            'file_path' => $path,
                            'file_name' => $file->getClientOriginalName(),
                        ]);
                        $documentsCount++;
                    }
                }
            }

            $typeText = $validated['type'] === 'chargement' ? 'de chargement' : 'de déchargement';
            $message = "✅ Votre demande {$typeText} a été enregistrée avec succès dans la base de données !";
            
            if ($documentsCount > 0) {
                $message .= " {$documentsCount} document(s) joint(s).";
            }
            
            $message .= " Numéro de demande: #{$portRequest->id}";

            \Log::info('Redirection vers dashboard avec message de succès');
            return redirect()->route('client.dashboard')->with('success', $message);

        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Erreur de validation:', $e->errors());
            $errorMessage = "❌ Erreur de validation : Veuillez corriger les champs suivants :";
            foreach ($e->errors() as $field => $errors) {
                $errorMessage .= " " . implode(', ', $errors);
            }
            return back()->with('error', $errorMessage)->withErrors($e->validator)->withInput($request->except('documents'));
            
        } catch (\Exception $e) {
            \Log::error('Erreur lors de la création de la demande: ' . $e->getMessage());
            $errorMessage = "❌ Erreur lors de l'enregistrement : " . $e->getMessage();
            return back()->with('error', $errorMessage)->withInput($request->except('documents'));
        }
    }

    public function testStoreRequest(Request $request)
    {
        // Log de debug pour vérifier si la méthode est appelée
        \Log::info('=== TEST storeRequest SANS MIDDLEWARE ===');
        \Log::info('Méthode HTTP: ' . $request->method());
        \Log::info('URL: ' . $request->url());
        \Log::info('Données reçues:', $request->all());
        
        $userId = auth()->id();
        \Log::info('User ID: ' . ($userId ?: 'Non connecté'));
        
        if (!$userId) {
            \Log::warning('Utilisateur non connecté');
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non connecté',
                'user_id' => null
            ]);
        }

        try {
            // Validation simple
            $validated = $request->validate([
                'driver_name' => 'required|string|max:255',
                'truck_registration' => 'required|string|max:255',
                'cargo_type' => 'required|string|max:255',
                'operation_date' => 'required|date',
                'operation_time' => 'required|string|max:10',
                'type' => 'required|in:chargement,dechargement',
            ]);

            // Créer la demande
            $portRequest = PortRequest::create([
                'user_id' => $userId,
                'driver_name' => $validated['driver_name'],
                'truck_registration' => $validated['truck_registration'],
                'cargo_type' => $validated['cargo_type'],
                'operation_date' => $validated['operation_date'],
                'operation_time' => $validated['operation_time'],
                'type' => $validated['type'],
                'status' => 'pending', // corrigé pour correspondre à la base
            ]);

            \Log::info('Demande créée avec succès:', ['id' => $portRequest->id]);

            return response()->json([
                'success' => true,
                'message' => 'Demande créée avec succès',
                'request_id' => $portRequest->id,
                'user_id' => $userId
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Erreur de validation:', $e->errors());
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->errors()
            ], 422);
            
        } catch (\Exception $e) {
            \Log::error('Erreur lors de la création: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création: ' . $e->getMessage()
            ], 500);
        }
    }

    public function showRequest($id)
    {
        $userId = auth()->id();
        $request = \App\Models\PortRequest::where('id', $id)->where('user_id', $userId)->firstOrFail();
        $documents = $request->documents;
        return view('client.show-request', compact('request', 'documents'));
    }
}
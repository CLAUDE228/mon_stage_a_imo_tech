<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Hash;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

// Routes publiques
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Routes d'authentification
Route::get('/auth', [AuthController::class, 'showLoginForm'])->name('auth');
Route::get('/login', function() {
    return redirect()->route('auth');
})->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route de test pour diagnostiquer l'authentification
Route::get('/test-auth', [AuthController::class, 'testAuth'])->name('test.auth');

// Route de test pour vérifier l'authentification avec des identifiants
Route::get('/test-login/{email}/{password}', function($email, $password) {
    if (Auth::attempt(['email' => $email, 'password' => $password])) {
        $user = Auth::user();
        return [
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role ? $user->role->name : 'Aucun rôle',
                'redirect_to' => $user->role && $user->role->name === 'admin' ? 'admin.dashboard' : 'client.dashboard'
            ]
        ];
    } else {
        return ['success' => false, 'message' => 'Identifiants invalides'];
    }
});

// Route de test pour simuler une connexion et redirection
Route::get('/test-redirect/{email}/{password}', function($email, $password) {
    if (Auth::attempt(['email' => $email, 'password' => $password])) {
        $user = Auth::user();
        if ($user->role && $user->role->name === 'admin') {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('client.dashboard');
        }
    } else {
        return redirect('/login')->with('error', 'Identifiants invalides');
    }
});

// Route de test pour vérifier l'état de l'authentification
Route::get('/check-auth', function() {
    if (Auth::check()) {
        $user = Auth::user();
        return [
            'authenticated' => true,
            'user_id' => $user->id,
            'user_name' => $user->name,
            'user_email' => $user->email,
            'role_id' => $user->role_id,
            'role_name' => $user->role ? $user->role->name : 'Aucun rôle',
            'session_id' => session()->getId(),
            'can_access_admin' => $user->role && $user->role->name === 'admin',
            'can_access_client' => $user->role && $user->role->name === 'client'
        ];
    } else {
        return [
            'authenticated' => false,
            'session_id' => session()->getId()
        ];
    }
});

// Route de test pour vérifier les liens de la page d'accueil
Route::get('/test-links', function() {
    return view('test-links');
});

// Route de test simple pour vérifier les routes
Route::get('/test-simple', function() {
    return view('test-simple');
});

// Route de test pour diagnostiquer l'inscription
Route::get('/test-register-page', function() {
    return view('test-register');
});

// Route de test pour les boutons
Route::get('/test-buttons', function() {
    return view('test-buttons');
});

// Route de test simple pour l'inscription
Route::post('/test-simple-register', function(Request $request) {
    try {
        // Validation simple
        if (!$request->name || !$request->email || !$request->password) {
            return response()->json(['success' => false, 'message' => 'Données manquantes']);
        }

        // Vérifier si l'email existe déjà
        if (\App\Models\User::where('email', $request->email)->exists()) {
            return response()->json(['success' => false, 'message' => 'Email déjà utilisé']);
        }

        // Créer l'utilisateur
        $user = \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'phone_number' => $request->phone_number ?? '+22800000000',
            'role_id' => $request->role_id ?? 6, // ID du rôle client
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Utilisateur créé avec succès',
            'user_id' => $user->id,
            'user_email' => $user->email
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erreur: ' . $e->getMessage()
        ]);
    }
});

// Route de test pour l'inscription simple
Route::get('/test-inscription-simple', function() {
    return view('test-inscription-simple');
});

// Route de test final pour l'inscription
Route::get('/test-final-inscription', function() {
    return view('test-final-inscription');
});

// Route de test pour la connexion
Route::get('/test-login', function() {
    return view('test-login');
});

// Route de test pour la connexion client
Route::get('/test-client-connection', function() {
    return view('test-client-connection');
});

// Route de test pour diagnostiquer l'inscription
Route::post('/test-register', function(Request $request) {
    try {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone_number' => 'required|string|max:20',
            'role_id' => 'required|exists:roles,id',
        ]);

        $user = \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'phone_number' => $request->phone_number,
            'role_id' => $request->role_id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Utilisateur créé avec succès',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role_id' => $user->role_id
            ]
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de la création',
            'error' => $e->getMessage()
        ]);
    }
});

// Route temporaire pour créer un admin de test (à supprimer en production)
Route::get('/create-admin', function() {
    $adminRole = Role::where('name', 'admin')->first();
    if (!$adminRole) {
        Role::create(['name' => 'admin']);
        Role::create(['name' => 'client']);
        $adminRole = Role::where('name', 'admin')->first();
    }
    
    // Vérifier si l'admin existe déjà
    $existingAdmin = User::where('email', 'admin@test.com')->first();
    if ($existingAdmin) {
        return "Admin existe déjà : {$existingAdmin->email} / password";
    }
    
    $admin = User::create([
        'name' => 'Admin Test',
        'email' => 'admin@test.com',
        'password' => 'password', // Le mutator s'occupera du hashage
        'phone_number' => '0123456789',
        'role_id' => $adminRole->id,
    ]);
    
    return "Admin créé : {$admin->email} / password";
});

// Route pour créer un administrateur personnalisé
Route::get('/create-custom-admin', function() {
    $adminRole = Role::where('name', 'admin')->first();
    if (!$adminRole) {
        Role::create(['name' => 'admin']);
        Role::create(['name' => 'client']);
        $adminRole = Role::where('name', 'admin')->first();
    }
    
    // Vérifier si l'admin existe déjà
    $existingAdmin = User::where('email', 'admin@port.com')->first();
    if ($existingAdmin) {
        return "Administrateur existe déjà : {$existingAdmin->email} / admin123";
    }
    
    $admin = User::create([
        'name' => 'Administrateur Port',
        'email' => 'admin@port.com',
        'password' => 'admin123',
        'phone_number' => '0123456789',
        'role_id' => $adminRole->id,
    ]);
    
    return "Administrateur créé : {$admin->email} / admin123";
});

// Route pour créer un client de test
Route::get('/create-test-client', function() {
    $clientRole = Role::where('name', 'client')->first();
    if (!$clientRole) {
        Role::create(['name' => 'admin']);
        Role::create(['name' => 'client']);
        $clientRole = Role::where('name', 'client')->first();
    }
    
    // Vérifier si le client existe déjà
    $existingClient = User::where('email', 'client@port.com')->first();
    if ($existingClient) {
        return "Client existe déjà : {$existingClient->email} / password";
    }
    
    $client = User::create([
        'name' => 'Client Test',
        'email' => 'client@port.com',
        'password' => 'password',
        'phone_number' => '0987654321',
        'role_id' => $clientRole->id,
    ]);
    
    return "Client créé : {$client->email} / password";
});

// Route de test pour vérifier les méthodes du modèle User
Route::get('/test-user-methods', function() {
    $user = User::with('role')->first();
    if (!$user) {
        return "Aucun utilisateur trouvé";
    }
    
    return [
        'user_id' => $user->id,
        'user_name' => $user->name,
        'role_name' => $user->role ? $user->role->name : 'Aucun rôle',
        'isAdmin' => $user->isAdmin(),
        'isClient' => $user->isClient(),
        'hasRole_admin' => $user->hasRole('admin'),
        'hasRole_client' => $user->hasRole('client'),
        'isAdminRole' => $user->isAdminRole(),
        'isClientRole' => $user->isClientRole(),
    ];
});

// Route de test pour vérifier le middleware
Route::get('/test-middleware', function() {
    if (Auth::check()) {
        $user = Auth::user();
        return [
            'user_connected' => true,
            'user_name' => $user->name,
            'role_name' => $user->role ? $user->role->name : 'Aucun rôle',
            'can_access_admin' => $user->role && $user->role->name === 'admin',
            'can_access_client' => $user->role && $user->role->name === 'client',
        ];
    } else {
        return ['user_connected' => false];
    }
});

// Route pour lister tous les utilisateurs (à supprimer en production)
Route::get('/list-users', function() {
    $users = User::with('role')->get();
    $userList = [];
    
    foreach ($users as $user) {
        $userList[] = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role ? $user->role->name : 'Aucun rôle',
            'created_at' => $user->created_at->format('d/m/Y H:i'),
        ];
    }
    
    return $userList;
});

// Route de test pour diagnostiquer l'accès client
Route::get('/test-client-access', function() {
    if (Auth::check()) {
        $user = Auth::user();
        return [
            'authenticated' => true,
            'user_id' => $user->id,
            'user_name' => $user->name,
            'user_email' => $user->email,
            'role_id' => $user->role_id,
            'role_name' => $user->role ? $user->role->name : 'Aucun rôle',
            'session_id' => session()->getId(),
            'can_access_client' => $user->role && $user->role->name === 'client',
            'csrf_token' => csrf_token(),
        ];
    } else {
        return [
            'authenticated' => false,
            'session_id' => session()->getId(),
            'csrf_token' => csrf_token(),
        ];
    }
})->name('test.client.access');

// Route temporaire pour tester l'accès direct au dashboard client
Route::get('/client-dashboard-test', function() {
    if (Auth::check()) {
        $user = Auth::user();
        $requests = \App\Models\PortRequest::where('user_id', $user->id)->get();
        return view('client.dashboard', compact('requests'));
    } else {
        return redirect('/login');
    }
})->name('client.dashboard.test');

// Routes pour les clients
Route::middleware(['auth', 'role:client'])->prefix('client')->group(function () {
    Route::get('/dashboard', [ClientController::class, 'dashboard'])->name('client.dashboard');
    Route::get('/create-loading', [ClientController::class, 'createLoadingForm'])->name('client.create-loading');
    Route::get('/create-unloading', [ClientController::class, 'createUnloadingForm'])->name('client.create-unloading');
    Route::post('/store-request', [ClientController::class, 'storeRequest'])->name('client.store-request');
    Route::get('/request/{id}', [ClientController::class, 'showRequest'])->name('client.show-request');
});

// Routes pour les administrateurs
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/pending-requests', [AdminController::class, 'pendingRequests'])->name('admin.pending-requests');
    Route::get('/validated-requests', [AdminController::class, 'validatedRequests'])->name('admin.validated-requests');
    Route::get('/request/{id}', [AdminController::class, 'showRequest'])->name('admin.show-request');
    Route::post('/request/{id}/validate', [AdminController::class, 'validateRequest'])->name('admin.validate-request');
    Route::get('/request/{id}/generate-pdf', [AdminController::class, 'generatePdf'])->name('admin.generate-pdf');
    Route::get('/statistics', [AdminController::class, 'statistics'])->name('admin.statistics');
    Route::post('/request/{id}/send-pdf', [AdminController::class, 'sendPdfByEmail'])->name('admin.send-pdf');
});

// Route de test pour vérifier l'enregistrement des demandes
Route::get('/test-request-creation', function() {
    try {
        $user = \App\Models\User::where('email', 'client@port.com')->first();
        if (!$user) {
            return 'Utilisateur client non trouvé';
        }
        
        $request = \App\Models\PortRequest::create([
            'user_id' => $user->id,
            'type' => 'chargement',
            'status' => 'pending',
            'driver_name' => 'Test Driver',
            'truck_registration' => 'TG-TEST-123',
            'cargo_type' => 'Test Cargo',
            'operation_date' => '2025-07-15',
            'operation_time' => '10:00',
            'observations' => 'Test observation'
        ]);
        
        return 'Test request créée avec succès! ID: ' . $request->id;
    } catch (\Exception $e) {
        return 'Erreur: ' . $e->getMessage();
    }
});

// Route de test système complet
Route::get('/test-system', function() {
    return view('test-system');
})->name('test.system');

// Route de test formulaire
Route::get('/test-form', function() {
    return view('test-form');
})->name('test.form');

// Route de test formulaire simple
Route::get('/test-simple', function() {
    return view('test-simple-form');
})->name('test.simple');

// Route de test directe pour storeRequest (sans middleware)
Route::post('/test-store-request', function(Request $request) {
    \Log::info('=== TEST DIRECT storeRequest ===');
    \Log::info('Méthode HTTP: ' . $request->method());
    \Log::info('URL: ' . $request->url());
    \Log::info('Données reçues:', $request->all());
    \Log::info('User ID: ' . (auth()->id() ?: 'Non connecté'));
    
    return response()->json([
        'success' => true,
        'message' => 'Test direct réussi',
        'data' => $request->all(),
        'user_id' => auth()->id()
    ]);
})->name('test.store.request');

// Route de test directe page
Route::get('/test-direct', function() {
    return view('test-direct');
})->name('test.direct');

// Route de test ultra simple
Route::get('/test-ultra-simple', function() {
    return view('test-ultra-simple');
})->name('test.ultra.simple');

// Route de test pour storeRequest sans middleware
Route::post('/test-store-request-no-middleware', [ClientController::class, 'testStoreRequest'])->name('test.store.request.no.middleware');

// Route de test final
Route::get('/test-final', function() {
    return view('test-final');
})->name('test.final');

// Route pour vérifier les logs
Route::get('/check-logs', function() {
    $logFile = storage_path('logs/laravel.log');
    if (file_exists($logFile)) {
        $logs = file_get_contents($logFile);
        $recentLogs = array_slice(explode("\n", $logs), -50);
        return implode("\n", $recentLogs);
    }
    return 'Aucun log trouvé';
});

// Route de test simple pour l'enregistrement
Route::get('/test-save-request', function() {
    try {
        // Trouver un utilisateur client
        $user = \App\Models\User::where('role', 'client')->first();
        if (!$user) {
            return 'Aucun utilisateur client trouvé';
        }
        
        // Créer une demande de test
        $request = \App\Models\PortRequest::create([
            'user_id' => $user->id,
            'type' => 'chargement',
            'status' => 'pending',
            'driver_name' => 'Test Driver',
            'truck_registration' => 'TG-TEST-123',
            'cargo_type' => 'Test Cargo',
            'cargo_weight_volume' => '20 tonnes',
            'operation_date' => '2025-07-15',
            'operation_time' => '10:00',
        ]);
        
        return '✅ Demande créée avec succès! ID: ' . $request->id . ', User: ' . $user->email;
    } catch (\Exception $e) {
        return '❌ Erreur: ' . $e->getMessage();
    }
});

// Route de test pour diagnostiquer l'erreur 419
Route::get('/test-auth-status', function() {
    return [
        'authenticated' => auth()->check(),
        'user' => auth()->user() ? [
            'id' => auth()->user()->id,
            'name' => auth()->user()->name,
            'email' => auth()->user()->email,
            'role' => auth()->user()->role
        ] : null,
        'session_id' => session()->getId(),
        'csrf_token' => csrf_token(),
        'session_data' => session()->all()
    ];
})->name('test.auth.status');

// Route de test pour le dashboard admin sans middleware
Route::get('/admin-dashboard-test', function() {
    if (!auth()->check()) {
        return 'Non connecté';
    }
    
    $user = auth()->user();
    if ($user->role !== 'admin') {
        return 'Pas admin';
    }
    
    $pendingRequests = \App\Models\PortRequest::where('status', 'pending')->count();
    $validatedRequests = \App\Models\PortRequest::where('status', 'validated')->count();
    
    return view('admin.dashboard', compact('pendingRequests', 'validatedRequests'));
})->name('admin.dashboard.test');

// Route de test pour le formulaire
Route::get('/test-form-simple', function() {
    return view('test-form-simple');
})->name('test.form.simple');

// Route de test pour soumettre le formulaire
Route::post('/test-form-submit', function(Request $request) {
    \Log::info('=== TEST FORM SUBMIT ===');
    \Log::info('Données reçues:', $request->all());
    \Log::info('User ID: ' . (auth()->id() ?: 'Non connecté'));
    
    try {
        $user = \App\Models\User::where('role', 'client')->first();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Aucun utilisateur client trouvé']);
        }
        
        $validated = $request->validate([
            'driver_name' => 'required|string|max:255',
            'truck_registration' => 'required|string|max:255',
            'cargo_type' => 'required|string|max:255',
            'operation_date' => 'required|date',
            'operation_time' => 'required|string|max:10',
            'type' => 'required|in:chargement,dechargement',
        ]);
        
        $portRequest = \App\Models\PortRequest::create([
            'user_id' => $user->id,
            'driver_name' => $validated['driver_name'],
            'truck_registration' => $validated['truck_registration'],
            'cargo_type' => $validated['cargo_type'],
            'cargo_weight_volume' => $request->cargo_weight_volume ?? null,
            'operation_date' => $validated['operation_date'],
            'operation_time' => $validated['operation_time'],
            'type' => $validated['type'],
            'status' => 'pending',
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Demande créée avec succès! ID: ' . $portRequest->id,
            'request_id' => $portRequest->id
        ]);
        
    } catch (\Exception $e) {
        \Log::error('Erreur lors de la création: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Erreur: ' . $e->getMessage()
        ], 500);
    }
})->name('test.form.submit');
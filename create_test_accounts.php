<?php

require_once 'vendor/autoload.php';

use App\Models\User;
use Illuminate\Support\Facades\Hash;

// Charger l'application Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Création des comptes de test ===\n\n";

try {
    // Créer un compte client de test
    $clientExists = User::where('email', 'client@test.com')->exists();
    if (!$clientExists) {
        $client = User::create([
            'name' => 'Client Test',
            'email' => 'client@test.com',
            'password' => 'password',
            'phone_number' => '+22800000001',
            'role_id' => 2, // ID du rôle client
        ]);
        echo "✅ Compte client créé : client@test.com / password\n";
    } else {
        echo "ℹ️  Compte client existe déjà : client@test.com / password\n";
    }

    // Créer un compte admin de test
    $adminExists = User::where('email', 'admin@test.com')->exists();
    if (!$adminExists) {
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => 'password',
            'phone_number' => '+22800000002',
            'role_id' => 1, // ID du rôle admin
        ]);
        echo "✅ Compte admin créé : admin@test.com / password\n";
    } else {
        echo "ℹ️  Compte admin existe déjà : admin@test.com / password\n";
    }

    echo "\n=== Comptes de test prêts ===\n";
    echo "Client : client@test.com / password\n";
    echo "Admin : admin@test.com / password\n";
    echo "\nURL de test : http://127.0.0.1:8000/test-client-connection\n";

} catch (Exception $e) {
    echo "❌ Erreur : " . $e->getMessage() . "\n";
} 
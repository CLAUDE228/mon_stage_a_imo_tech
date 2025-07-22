<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Role;

class CreateTestUsers extends Command
{
    protected $signature = 'create:test-users';
    protected $description = 'Créer les comptes de test admin et client';

    public function handle()
    {
        $this->info('Création des comptes de test...');

        // Créer les rôles s'ils n'existent pas
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $clientRole = Role::firstOrCreate(['name' => 'client']);

        $this->info('Rôles vérifiés/créés');

        // Créer l'admin de test
        if (!User::where('email', 'admin@port-lome.com')->exists()) {
            User::create([
                'name' => 'Admin Port',
                'email' => 'admin@port-lome.com',
                'password' => 'admin123',
                'phone_number' => '+22800000001',
                'role_id' => $adminRole->id,
            ]);
            $this->info('✅ Admin créé: admin@port-lome.com / admin123');
        } else {
            $this->info('ℹ️ Admin existe déjà');
        }

        // Créer le client de test
        if (!User::where('email', 'client@port-lome.com')->exists()) {
            User::create([
                'name' => 'Client Test',
                'email' => 'client@port-lome.com',
                'password' => 'client123',
                'phone_number' => '+22800000002',
                'role_id' => $clientRole->id,
            ]);
            $this->info('✅ Client créé: client@port-lome.com / client123');
        } else {
            $this->info('ℹ️ Client existe déjà');
        }

        $this->info('Comptes de test prêts !');
        $this->info('URL de test: http://127.0.0.1:8000/login');
    }
}

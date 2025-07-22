<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Role;

class UpdateExistingUsersRoles extends Command
{
    protected $signature = 'update:user-roles';
    protected $description = 'Mettre à jour les rôles des utilisateurs existants';

    public function handle()
    {
        $this->info('Mise à jour des rôles des utilisateurs...');

        // Mettre à jour les utilisateurs existants
        $users = User::whereNull('role')->get();
        
        foreach ($users as $user) {
            // Par défaut, assigner le rôle 'client'
            $user->update(['role' => 'client']);
            $this->info("Utilisateur {$user->email} mis à jour avec le rôle 'client'");
        }

        // Créer des comptes de test si nécessaire
        if (!User::where('email', 'admin@port-lome.com')->exists()) {
            User::create([
                'name' => 'Admin Port',
                'email' => 'admin@port-lome.com',
                'password' => 'admin123',
                'phone_number' => '+22800000001',
                'role' => 'admin',
            ]);
            $this->info('Compte admin créé');
        }

        if (!User::where('email', 'client@port-lome.com')->exists()) {
            User::create([
                'name' => 'Client Test',
                'email' => 'client@port-lome.com',
                'password' => 'client123',
                'phone_number' => '+22800000002',
                'role' => 'client',
            ]);
            $this->info('Compte client créé');
        }

        $this->info('Mise à jour terminée !');
    }
}

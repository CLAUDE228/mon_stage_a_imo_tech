<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Mettre à jour les statuts existants
        DB::statement("UPDATE requests SET status = 'pending' WHERE status = 'en_attente'");
        DB::statement("UPDATE requests SET status = 'validated' WHERE status = 'valide'");
        
        // Modifier la colonne status pour accepter les nouveaux statuts
        DB::statement("ALTER TABLE requests MODIFY COLUMN status ENUM('pending', 'validated') DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revenir aux anciens statuts
        DB::statement("UPDATE requests SET status = 'en_attente' WHERE status = 'pending'");
        DB::statement("UPDATE requests SET status = 'valide' WHERE status = 'validated'");
        
        // Remettre l'ancienne définition
        DB::statement("ALTER TABLE requests MODIFY COLUMN status ENUM('en_attente', 'valide') DEFAULT 'en_attente'");
    }
};

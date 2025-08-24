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
        // D'abord, modifier la colonne status pour accepter des valeurs plus longues
        DB::statement("ALTER TABLE requests MODIFY COLUMN status VARCHAR(20) DEFAULT 'en_attente'");
        
        // Ensuite, mettre à jour les valeurs existantes
        DB::statement("UPDATE requests SET status = 'en_attente' WHERE status = 'pending'");
        DB::statement("UPDATE requests SET status = 'valide' WHERE status = 'validated'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revenir aux valeurs anglaises
        DB::statement("UPDATE requests SET status = 'pending' WHERE status = 'en_attente'");
        DB::statement("UPDATE requests SET status = 'validated' WHERE status = 'valide'");
        
        // Remettre la définition originale
        DB::statement("ALTER TABLE requests MODIFY COLUMN status ENUM('pending', 'validated') DEFAULT 'pending'");
    }
};

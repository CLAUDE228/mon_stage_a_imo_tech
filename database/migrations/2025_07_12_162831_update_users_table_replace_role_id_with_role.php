<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // Supprimer la contrainte de clé étrangère d'abord
            $table->dropForeign(['role_id']);
            
            // Supprimer la colonne role_id
            $table->dropColumn('role_id');
            
            // Ajouter la nouvelle colonne role
            $table->enum('role', ['client', 'admin'])->after('email')->default('client');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            // Supprimer la colonne role
            $table->dropColumn('role');
            
            // Recréer la colonne role_id
            $table->foreignId('role_id')->after('email')->constrained();
        });
    }
};

            $table->foreignId('role_id')->after('email')->constrained();
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->enum('type', ['chargement', 'dechargement']);
            $table->enum('status', ['en_attente', 'valide'])->default('en_attente');
            $table->string('driver_name');
            $table->string('truck_registration');
            $table->string('cargo_type');
            $table->date('operation_date');
            $table->string('passage_number')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('requests');
    }
};
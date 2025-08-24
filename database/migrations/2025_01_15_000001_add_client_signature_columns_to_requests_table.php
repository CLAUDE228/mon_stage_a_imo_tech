<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('requests', function (Blueprint $table) {
            // Colonnes pour la signature du client
            if (!Schema::hasColumn('requests', 'client_signature')) {
                $table->string('client_signature')->nullable()->after('observations');
            }
            if (!Schema::hasColumn('requests', 'client_signature_date')) {
                $table->timestamp('client_signature_date')->nullable()->after('client_signature');
            }
            
            // Colonnes pour le QR code et scan
            if (!Schema::hasColumn('requests', 'qr_code_data')) {
                $table->string('qr_code_data')->nullable()->after('client_signature_date');
            }
            if (!Schema::hasColumn('requests', 'arrival_time')) {
                $table->timestamp('arrival_time')->nullable()->after('qr_code_data');
            }
            if (!Schema::hasColumn('requests', 'exit_time')) {
                $table->timestamp('exit_time')->nullable()->after('arrival_time');
            }
            if (!Schema::hasColumn('requests', 'parking_status')) {
                $table->enum('parking_status', ['not_arrived', 'in_parking', 'exited'])->default('not_arrived')->after('exit_time');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('requests', function (Blueprint $table) {
            $table->dropColumn([
                'client_signature',
                'client_signature_date',
                'qr_code_data',
                'arrival_time',
                'exit_time',
                'parking_status'
            ]);
        });
    }
}; 
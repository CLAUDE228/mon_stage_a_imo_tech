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
            if (!Schema::hasColumn('requests', 'operation_time')) {
                $table->string('operation_time')->nullable()->after('operation_date');
            }
            if (!Schema::hasColumn('requests', 'observations')) {
                $table->text('observations')->nullable()->after('operation_time');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('requests', function (Blueprint $table) {
            if (Schema::hasColumn('requests', 'operation_time')) {
                $table->dropColumn('operation_time');
            }
            if (Schema::hasColumn('requests', 'observations')) {
                $table->dropColumn('observations');
            }
        });
    }
};

                $table->dropColumn('observations');
            }
        });
    }
};

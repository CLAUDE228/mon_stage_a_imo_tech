<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('requests', function (Blueprint $table) {
            if (!Schema::hasColumn('requests', 'cargo_weight_volume')) {
                $table->string('cargo_weight_volume')->nullable()->after('cargo_type');
            }
        });
    }

    public function down()
    {
        Schema::table('requests', function (Blueprint $table) {
            if (Schema::hasColumn('requests', 'cargo_weight_volume')) {
                $table->dropColumn('cargo_weight_volume');
            }
        });
    }
};

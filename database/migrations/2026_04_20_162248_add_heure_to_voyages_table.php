<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('voyages', function (Blueprint $table) {

            if (!Schema::hasColumn('voyages', 'heure_depart')) {
                $table->time('heure_depart')->after('date_depart');
            }

        });
    }

    public function down(): void
    {
        Schema::table('voyages', function (Blueprint $table) {

            if (Schema::hasColumn('voyages', 'heure_depart')) {
                $table->dropColumn('heure_depart');
            }

        });
    }
};

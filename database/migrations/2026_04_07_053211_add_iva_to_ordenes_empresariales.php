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
        Schema::table('ordenes_empresariales', function (Blueprint $table) {
            if (!Schema::hasColumn('ordenes_empresariales', 'subtotal')) {
                $table->decimal('subtotal', 10, 2)->default(0)->after('estado');
            }
            if (!Schema::hasColumn('ordenes_empresariales', 'iva')) {
                $table->decimal('iva', 10, 2)->default(0)->after('subtotal');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ordenes_empresariales', function (Blueprint $table) {
            if (Schema::hasColumn('ordenes_empresariales', 'subtotal')) {
                $table->dropColumn('subtotal');
            }
            if (Schema::hasColumn('ordenes_empresariales', 'iva')) {
                $table->dropColumn('iva');
            }
        });
    }
};

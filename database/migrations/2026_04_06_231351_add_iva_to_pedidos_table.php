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
        Schema::table('pedidos', function (Blueprint $table) {
            if (!Schema::hasColumn('pedidos', 'subtotal')) {
                $table->decimal('subtotal', 10, 2)->default(0)->after('direccion');
            }
            if (!Schema::hasColumn('pedidos', 'iva')) {
                $table->decimal('iva', 10, 2)->default(0)->after('subtotal');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            if (Schema::hasColumn('pedidos', 'subtotal')) {
                $table->dropColumn('subtotal');
            }
            if (Schema::hasColumn('pedidos', 'iva')) {
                $table->dropColumn('iva');
            }
        });
    }
};

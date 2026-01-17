<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('total_harga', 15, 2)->change();
        });

        Schema::table('detail_orders', function (Blueprint $table) {
            $table->decimal('subtotal_harga', 15, 2)->change();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('total_harga', 10, 2)->change();
        });

        Schema::table('detail_orders', function (Blueprint $table) {
            $table->decimal('subtotal_harga', 10, 2)->change();
        });
    }
};

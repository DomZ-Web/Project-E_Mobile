<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'payment_status')) {
                $table->string('payment_status')->default('Pending');
            }
            if (!Schema::hasColumn('orders', 'delivery_status')) {
                $table->string('delivery_status')->default('Order Placed');
            }
            if (!Schema::hasColumn('orders', 'delivery_location')) {
                $table->text('delivery_location')->nullable();
            }
            if (!Schema::hasColumn('orders', 'phone')) {
                $table->string('phone', 30)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['payment_status', 'delivery_status', 'delivery_location', 'phone']);
        });
    }
};
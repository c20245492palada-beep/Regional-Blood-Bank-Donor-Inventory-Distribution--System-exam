<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            if (Schema::hasColumn('appointments', 'payment_method')) {
                $table->dropColumn('payment_method');
            }

            if (Schema::hasColumn('appointments', 'payment_status')) {
                $table->dropColumn('payment_status');
            }

            if (Schema::hasColumn('appointments', 'checkout_session_id')) {
                $table->dropUnique(['checkout_session_id']);
                $table->dropColumn('checkout_session_id');
            }

            if (Schema::hasColumn('appointments', 'checkout_url')) {
                $table->dropColumn('checkout_url');
            }
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->string('payment_method', 20)->nullable();
            $table->string('payment_status', 20)->default('Pending');
            $table->string('checkout_session_id')->nullable()->unique();
            $table->text('checkout_url')->nullable();
        });
    }
};

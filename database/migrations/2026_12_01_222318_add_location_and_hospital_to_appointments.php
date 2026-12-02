<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('hospitals', function (Blueprint $table) {
            $table->string('province', 100)->default('Negros Occidental')->after('hospital_name');
        });

        Schema::table('appointments', function (Blueprint $table) {
            $table->foreignId('hospital_id')->nullable()->after('user_id')->constrained()->nullOnDelete();
        });

        DB::table('hospitals')->update(['province' => 'Negros Occidental']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('hospital_id');
        });

        Schema::table('hospitals', function (Blueprint $table) {
            $table->dropColumn('province');
        });
    }
};

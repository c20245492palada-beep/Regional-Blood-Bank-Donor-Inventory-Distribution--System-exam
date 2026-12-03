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
            $table->boolean('visible_to_patients')->default(true);
            $table->boolean('visible_to_admin')->default(true);
        });

        $timestamp = now();

        DB::table('hospitals')->upsert([
            [
                'hospital_name' => 'Corazon Locsin Montelibano Memorial Regional Hospital',
                'province' => 'Negros Occidental',
                'visible_to_patients' => true,
                'visible_to_admin' => false,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'hospital_name' => 'Bacolod Adventist Medical Center',
                'province' => 'Negros Occidental',
                'visible_to_patients' => true,
                'visible_to_admin' => false,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'hospital_name' => 'Riverside Medical Center, Inc.',
                'province' => 'Negros Occidental',
                'visible_to_patients' => true,
                'visible_to_admin' => false,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
        ], ['hospital_name'], [
            'province',
            'visible_to_patients',
            'visible_to_admin',
            'updated_at',
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('hospitals')
            ->whereIn('hospital_name', [
                'Corazon Locsin Montelibano Memorial Regional Hospital',
                'Bacolod Adventist Medical Center',
                'Riverside Medical Center, Inc.',
            ])
            ->update([
                'visible_to_patients' => true,
                'visible_to_admin' => true,
            ]);

        // Keep hospital rows because appointments or requests may reference them.
        Schema::table('hospitals', function (Blueprint $table) {
            $table->dropColumn(['visible_to_patients', 'visible_to_admin']);
        });
    }
};

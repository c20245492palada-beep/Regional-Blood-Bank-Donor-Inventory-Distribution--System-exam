<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::transaction(function (): void {
            $hospitalIds = DB::table('hospitals')
                ->where('hospital_name', 'St. Luke Medical Center')
                ->pluck('id');

            if ($hospitalIds->isEmpty()) {
                return;
            }

            $requestIds = DB::table('hospital_requests')
                ->whereIn('hospital_id', $hospitalIds)
                ->pluck('id');

            DB::table('distribution_logs')
                ->whereIn('hospital_request_id', $requestIds)
                ->delete();

            DB::table('hospital_requests')
                ->whereIn('id', $requestIds)
                ->delete();

            DB::table('hospitals')
                ->whereIn('id', $hospitalIds)
                ->delete();
        });
    }

    /**
     * Reverse the migrations.
     * Deleted hospital request data can only be restored from a database backup.
     */
    public function down(): void {}
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update existing campaigns with 'disabled' status to 'deleted'
        DB::table('campaigns')
            ->where('status', 'disabled')
            ->update(['status' => 'deleted']);
            
        // Add expired status for campaigns that have passed their end date
        DB::table('campaigns')
            ->where('status', 'active')
            ->where('ends_at', '<', now())
            ->whereNotNull('ends_at')
            ->update(['status' => 'expired']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert 'deleted' status back to 'disabled'
        DB::table('campaigns')
            ->where('status', 'deleted')
            ->update(['status' => 'disabled']);
            
        // Revert 'expired' status back to 'active'
        DB::table('campaigns')
            ->where('status', 'expired')
            ->update(['status' => 'active']);
    }
};

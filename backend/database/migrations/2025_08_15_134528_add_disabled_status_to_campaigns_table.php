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
        // Add a comment to document the new status values
        // Campaign status can now be: active, paused, disabled
        // disabled = user was deleted, campaign is permanently inactive
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No changes needed - this migration just documents the new status option
        // The 'disabled' status will be handled at the application level
    }
};

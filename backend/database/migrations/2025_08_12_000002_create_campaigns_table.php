<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->string('summary')->nullable();
            $table->text('description')->nullable();
            $table->string('category')->nullable();
            $table->string('department')->nullable();
            $table->string('image_url')->nullable();
            $table->json('media')->nullable();
            $table->decimal('goal_amount', 12, 2)->nullable();
            $table->unsignedTinyInteger('match_percentage')->default(0);
            $table->date('starts_at')->nullable();
            $table->date('ends_at')->nullable();
            $table->string('status')->default('active'); // active|paused
            $table->timestamps();
            $table->index(['status','category','department']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('campaigns');
    }
};

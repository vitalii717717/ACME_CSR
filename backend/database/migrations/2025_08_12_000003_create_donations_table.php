<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('campaign_id')->constrained()->cascadeOnDelete();
            $table->decimal('amount', 12, 2);
            $table->string('currency', 3)->default('EUR');
            $table->string('status')->default('pending'); // pending|succeeded|failed|refunded
            $table->string('method')->default('card'); // card|bank_account|payroll
            $table->boolean('is_recurring')->default(false);
            $table->boolean('is_anonymous')->default(false);
            $table->text('note')->nullable();
            $table->string('payment_gateway')->nullable();
            $table->string('payment_reference')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->index(['campaign_id','status']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('donations');
    }
};

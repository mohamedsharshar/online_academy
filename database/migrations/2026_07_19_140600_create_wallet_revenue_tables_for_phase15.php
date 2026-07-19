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
        // 1. Wallets
        Schema::create('wallets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->decimal('balance', 10, 2)->default(0);
            $table->string('currency')->default('EGP');
            $table->string('status')->default('active'); // active, frozen
            $table->timestamps();
        });

        Schema::create('wallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wallet_id')->constrained()->cascadeOnDelete();
            $table->string('transaction_number')->unique();
            
            $table->string('type'); // credit, debit
            $table->string('source'); // course_purchase, refund, withdrawal, adjustment, bonus, commission
            
            $table->decimal('amount', 10, 2);
            $table->decimal('balance_before', 10, 2);
            $table->decimal('balance_after', 10, 2);
            
            $table->nullableMorphs('reference'); // To link to Order, WithdrawalRequest, etc.
            $table->json('meta')->nullable(); // Extra details/notes
            
            $table->timestamps();
        });

        // 2. Revenues
        Schema::create('revenues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('order_item_id')->nullable()->constrained()->nullOnDelete(); // Source of revenue
            
            $table->decimal('gross_amount', 10, 2);
            $table->decimal('platform_commission', 10, 2);
            $table->decimal('net_amount', 10, 2);
            
            $table->string('status')->default('pending'); // pending, available, withdrawn, refunded
            $table->timestamps();
        });

        // 3. Withdrawal Requests
        Schema::create('withdrawal_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            
            $table->decimal('amount', 10, 2);
            $table->string('status')->default('pending'); // pending, processing, approved, rejected, completed, cancelled
            
            $table->string('payment_method')->nullable(); // bank_transfer, vodafone_cash
            $table->json('payment_details')->nullable();
            
            $table->text('admin_notes')->nullable();
            $table->timestamp('processed_at')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('withdrawal_requests');
        Schema::dropIfExists('revenues');
        Schema::dropIfExists('wallet_transactions');
        Schema::dropIfExists('wallets');
    }
};

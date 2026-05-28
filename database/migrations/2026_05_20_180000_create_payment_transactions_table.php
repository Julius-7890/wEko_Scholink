<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->foreignId('fee_payment_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->decimal('amount', 12, 2);
            $table->enum('payment_method', ['orange_money', 'mtn_mobile_money', 'bank_transfer', 'cash', 'cheque', 'other']);
            $table->string('provider_reference')->nullable()->unique();
            $table->string('transaction_reference')->unique();
            $table->enum('status', ['initiated', 'pending', 'completed', 'failed', 'reconciled'])->default('initiated');
            $table->timestamp('reconciled_at')->nullable();
            $table->text('reconciliation_notes')->nullable();
            $table->text('error_message')->nullable();
            $table->json('metadata')->nullable(); // Provider-specific data
            $table->timestamps();

            $table->index(['school_id', 'status', 'created_at']);
            $table->index(['student_id', 'status']);
            $table->index(['payment_method', 'status']);
            $table->index(['provider_reference']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_transactions');
    }
};

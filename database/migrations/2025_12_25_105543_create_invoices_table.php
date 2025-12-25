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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();

            $table->foreignId('bill_to_id')->constrained('bill_tos')->cascadeOnDelete();
            $table->foreignId('ship_to_id')->constrained('ship_tos')->cascadeOnDelete();

            $table->string('invoice_id');

            $table->date('invoice_date');

            $table->json('bank_details')->nullable();
            $table->decimal('tax', 10, 2)->default(0);
            $table->decimal('total', 12, 2)->default(0);

            // Indexes
            $table->index('invoice_id');
            $table->index(['bill_to_id', 'ship_to_id']);
            $table->index('total');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};

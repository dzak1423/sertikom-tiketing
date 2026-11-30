<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('midtrans_order_id', 50)->unique(); // order_code + nomor percobaan
            $table->string('method', 50)->nullable(); // diisi dari payment_type Midtrans
            $table->decimal('amount', 12, 2);
            $table->string('status', 20)->default('pending'); // pending | paid | failed | expired
            $table->string('snap_token')->nullable();
            $table->string('transaction_id')->nullable();
            $table->json('raw_response')->nullable(); // bukti transaksi Sandbox
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};

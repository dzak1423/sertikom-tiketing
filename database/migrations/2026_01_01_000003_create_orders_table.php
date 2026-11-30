<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code', 30)->unique();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('order_type', 20); // general | school
            $table->date('visit_date');
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->string('status', 30); // lihat konstanta di App\Models\Order
            $table->timestamp('expires_at')->nullable(); // batas waktu pembayaran
            $table->timestamps();

            $table->index('status');
            $table->index('visit_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

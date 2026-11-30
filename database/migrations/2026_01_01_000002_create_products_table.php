<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('type', 20); // ticket | school_package
            $table->text('description')->nullable();
            $table->string('image')->nullable(); // path di storage/app/public/products
            $table->decimal('price', 12, 2);
            $table->unsignedInteger('min_participants')->nullable(); // khusus paket sekolah
            $table->text('terms')->nullable(); // ketentuan kunjungan
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['type', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

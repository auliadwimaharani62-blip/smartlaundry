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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_code', 30)->unique();
            $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('package_id')->constrained('packages')->restrictOnDelete();
            $table->decimal('weight_or_qty', 8, 2)->nullable();
            $table->unsignedInteger('total_price')->default(0);
            $table->boolean('is_pickup')->default(false);
            $table->text('pickup_address')->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', [
                'Menunggu Penjemputan',
                'Proses Cuci',
                'Siap Diantar/Diambil',
                'Selesai',
            ])->default('Menunggu Penjemputan');
            $table->enum('payment_status', [
                'Belum Bayar',
                'Lunas',
            ])->default('Belum Bayar');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};

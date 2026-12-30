<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('adoption_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Alamat pengiriman
            $table->string('recipient_name');
            $table->string('recipient_phone');
            $table->string('recipient_address');
            $table->string('recipient_city');        // nama kota
            $table->string('recipient_city_id');     // ID kota Raja Ongkir
            $table->string('recipient_province');
            $table->string('recipient_postal_code')->nullable();

            // Pengiriman
            $table->string('courier');               // jne, j&t, pos, dll
            $table->string('courier_service');       // REG, OKE, YES, dll
            $table->string('courier_service_name');  // Nama layanan
            $table->integer('weight')->default(1000); // gram
            $table->integer('shipping_cost');        // rupiah
            $table->integer('estimated_days');       // hari

            // Payment
            $table->string('payment_method')->nullable(); // qris, bca, bni, bri, mandiri
            $table->string('payment_status')->default('pending'); // pending, paid, failed, expired
            $table->string('midtrans_order_id')->unique()->nullable();
            $table->string('midtrans_transaction_id')->nullable();
            $table->text('payment_url')->nullable();     // snap URL
            $table->string('va_number')->nullable();     // untuk bank transfer
            $table->string('qr_url')->nullable();        // untuk QRIS
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('payment_expired_at')->nullable();

            // Status pengiriman
            $table->string('status')->default('waiting_payment');
            // waiting_payment → paid → processing → shipped → delivered

            $table->string('tracking_number')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
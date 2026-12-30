<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 20)->nullable()->after('email');
            $table->text('address')->nullable()->after('phone');

            // Data rumah & lingkungan
            $table->enum('home_type', ['rumah', 'apartemen', 'kost', 'lainnya'])->nullable()->after('address');
            $table->boolean('has_yard')->nullable()->after('home_type');       // ada halaman?
            $table->boolean('has_other_pets')->nullable()->after('has_yard');  // sudah punya hewan lain?
            $table->text('home_notes')->nullable()->after('has_other_pets');   // catatan tambahan

            // Dokumen pendukung
            $table->string('id_document')->nullable()->after('home_notes');   // path foto KTP
            $table->string('home_photo')->nullable()->after('id_document');   // path foto rumah
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone', 'address', 'home_type', 'has_yard',
                'has_other_pets', 'home_notes', 'id_document', 'home_photo',
            ]);
        });
    }
};
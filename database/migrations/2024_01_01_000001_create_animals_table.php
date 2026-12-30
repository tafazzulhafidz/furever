<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('animals', function (Blueprint $table) {
            $table->id();

            // Identitas
            $table->string('name', 100);
            $table->string('species', 50);              // kucing, anjing, dll
            $table->string('breed', 100)->nullable();   // ras
            $table->enum('gender', ['jantan', 'betina']);
            $table->unsignedTinyInteger('age')->default(0);
            $table->string('age_unit', 10)->default('tahun'); // tahun / bulan
            $table->decimal('weight', 5, 2)->nullable(); // kg
            $table->string('color', 100)->nullable();
            $table->string('origin', 150)->nullable();

            // Deskripsi
            $table->text('description');
            $table->json('traits')->nullable();          // ["Jinak","Playful",...]
            $table->text('special_needs')->nullable();

            // Kesehatan
            $table->string('vaccinated', 10)->nullable(); // 1, 0, partial
            $table->boolean('sterilized')->nullable();
            $table->text('health_notes')->nullable();

            // Status
            $table->enum('status', ['available', 'pending', 'adopted'])->default('available');

            // Lokasi
            $table->string('location', 150)->nullable();
            $table->string('shelter_name', 150)->nullable();

            // Foto
            $table->string('photo')->nullable(); // path di storage/public/animals/

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('animals');
    }
};
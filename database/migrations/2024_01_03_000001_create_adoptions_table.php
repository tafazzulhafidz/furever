<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('adoptions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->foreignId('animal_id')->constrained()->cascadeOnDelete();
        
        // --- DATA FORM BARU ---
        $table->string('applicant_name');
        $table->string('applicant_phone');
        $table->string('applicant_job')->nullable();
        $table->text('applicant_address');
        
        $table->string('home_type');
        $table->boolean('has_yard')->default(false);
        $table->boolean('has_fence')->default(false);
        $table->integer('adults_count');
        $table->integer('children_count')->default(0);
        $table->text('other_pets_desc')->nullable();
        
        $table->string('has_experience');
        $table->string('daily_time')->nullable();
        $table->string('caretaker')->nullable();
        $table->text('message'); // Ini alasan adopsi
        // ----------------------

        $table->string('status')->default('pending');
        $table->text('admin_note')->nullable();
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('adoptions');
    }
};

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
        Schema::create('nearest_hospitals', function (Blueprint $table) {
            $table->uuid('id')->primary();

            // Penanda satu record utama
            $table->string('record_key', 30)->unique();

            $table->string('name', 200);
            $table->text('address');

            $table->string('phone', 50)->nullable();

            $table->decimal('distance_km', 7, 2)->nullable();
            $table->unsignedSmallInteger('estimated_minutes')->nullable();

            $table->text('google_maps_url')->nullable();

            $table->text('description_en')->nullable();
            $table->text('description_id')->nullable();

            $table->boolean('is_active')->default(true);
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->string('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nearest_hospitals');
    }
};

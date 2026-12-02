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
        Schema::create('villa_managers', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->string('name');
            $table->string('position')->default('Villa Manager');
            $table->string('photo')->nullable();

            $table->string('phone_number', 30)->nullable();
            $table->string('whatsapp_number', 30)->nullable();
            $table->string('email')->nullable();
            $table->text('description')->nullable();

            $table->enum('status', [
                'ON_DUTY',
                'OFF_DUTY',
                'ON_LEAVE',
                'UNAVAILABLE',
                'INACTIVE',
            ])->default('OFF_DUTY');

            $table->timestamp('status_updated_at')->nullable();

            $table->boolean('is_active')->default(true);
            $table->boolean('is_public')->default(true);
            $table->unsignedInteger('sort_order')->default(0);

            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->string('deleted_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['is_active', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('villa_managers');
    }
};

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
        Schema::create('items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('category_code');
            $table->string('item_code')->nullable();
            $table->string('name');
            $table->string('unit_code');
            $table->string('account_code');
            $table->boolean('existing_status');

            $table->string('created_by');
            $table->string('updated_by')->nullable();
            $table->string('deleted_by')->nullable();

            $table->foreign('created_by')
                ->references('nik')
                ->on('users')
                ->cascadeOnDelete();

            $table->foreign('updated_by')
                ->references('nik')
                ->on('users')
                ->cascadeOnDelete();

            $table->foreign('deleted_by')
                ->references('nik')
                ->on('users')
                ->cascadeOnDelete();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};

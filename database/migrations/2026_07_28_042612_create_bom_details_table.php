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
        Schema::create('bom_details', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->string('bom_id');
            $table->foreign('bom_id')
                ->references('id')
                ->on('boms')
                ->cascadeOnDelete();

            $table->string('item_id');
            $table->foreign('item_id')
                ->references('id')
                ->on('items')
                ->cascadeOnDelete();

            $table->float('consumption');
            $table->string('unit_code')->nullable();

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
        Schema::dropIfExists('bom_details');
    }
};

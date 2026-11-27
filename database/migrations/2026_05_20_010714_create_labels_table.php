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
        Schema::create('labels', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('label_document_id');
            $table->foreign('label_document_id')
                ->references('id')
                ->on('label_documents')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->uuid('category_id');
            $table->foreign('category_id')
                ->references('id')
                ->on('categories')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->uuid('po_status_id');
            $table->foreign('po_status_id')
                ->references('id')
                ->on('po_statuses')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->string('order');

            $table->date('delivery_date');
            $table->date('cutting_date');

            $table->string('item_desc');
            $table->string('no_po')->index();
            $table->integer('qty_po');
            $table->string('code_fabric');

            $table->string('code_cutting')->nullable()->index();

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
        Schema::dropIfExists('labels');
    }
};

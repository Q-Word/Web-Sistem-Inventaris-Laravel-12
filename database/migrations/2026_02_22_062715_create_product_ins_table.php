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
        Schema::create('product_ins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->index()
                ->constrained('users', 'id')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('product_item_id')
                ->index()
                ->constrained('product_items', 'id')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('source_id')
                ->index()
                ->constrained('sources', 'id')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->date('in_date');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_ins');
    }
};

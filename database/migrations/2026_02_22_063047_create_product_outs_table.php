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
        Schema::create('product_outs', function (Blueprint $table) {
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
            $table->foreignId('cause_id')
                ->index()
                ->constrained('causes', 'id')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->date('out_date');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_outs');
    }
};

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
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->string('inventory_code')->unique();
            $table->string('name');
            $table->foreignId('category_id')
                ->index()
                ->constrained('categories', 'id')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('unit_id')
                ->index()
                ->constrained('units', 'id')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->unsignedInteger('stock');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};

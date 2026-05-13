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
        Schema::create('inventory', function (Blueprint $table) {
            $table->id();
            $table->string('item_name');
            $table->string('category');
            $table->string('unit');
            $table->decimal('qty', 10, 2)->default(0);
            $table->decimal('threshold', 10, 2)->default(0);
            $table->decimal('max_qty', 10, 2)->nullable();
            $table->enum('type', ['Raw Materials', 'Beverage', 'Packaging', 'Other'])->default('Raw Materials');
            $table->string('storage_location')->nullable();
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory');
    }
};

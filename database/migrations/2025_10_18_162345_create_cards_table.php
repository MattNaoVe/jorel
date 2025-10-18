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
        Schema::create('cards', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('class');
            $table->boolean('is_super')->default(False);
            $table->decimal('size', 6, 2); 
            $table->decimal('max_deep', 6, 2);
            $table->decimal('min_deep', 6, 2);
            $table->integer('babies')->default(0);
            $table->decimal('babies_size', 6, 2);
    
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cards');
    }
};

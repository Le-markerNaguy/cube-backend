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
    Schema::create('variation_plats', function (Blueprint $table) {
        $table->id();
        $table->foreignId('plat_id')
              ->constrained()
              ->cascadeOnDelete();

        $table->string('nom'); // petit, moyen, grand
        $table->decimal('prix', 10, 2);
        $table->timestamps();
    });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('variation_plats');
    }
};

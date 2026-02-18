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
    Schema::create('ligne_paniers', function (Blueprint $table) {
        $table->id();

        $table->foreignId('panier_id')
              ->constrained()
              ->cascadeOnDelete();

        $table->foreignId('plat_id')
              ->nullable()
              ->constrained()
              ->nullOnDelete();

        $table->foreignId('plat_personnalise_id')
              ->nullable()
              ->constrained('plat_personnalises')
              ->nullOnDelete();

        $table->integer('quantite');
        $table->decimal('prix_unitaire', 10, 2);
        $table->decimal('sous_total', 10, 2);

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ligne_paniers');
    }
};

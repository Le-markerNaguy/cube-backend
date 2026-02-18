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
       Schema::create('perso_accompagnements', function (Blueprint $table) {
    $table->id();

    $table->foreignId('plat_personnalise_id')
          ->constrained()
          ->cascadeOnDelete();

    $table->foreignId('plat_id')->constrained()->cascadeOnDelete();
    $table->foreignId('variation_plat_id')->constrained()->cascadeOnDelete();

    $table->integer('quantite');
    $table->decimal('prix_calcule', 10, 2);

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perso_accompagnements');
    }
};

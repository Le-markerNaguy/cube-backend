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
       Schema::create('commandes', function (Blueprint $table) {
    $table->id();

    $table->foreignId('user_id')
          ->constrained()
          ->cascadeOnDelete();

    $table->foreignId('panier_id')
          ->constrained()
          ->cascadeOnDelete();

    $table->decimal('total', 10, 2);

    $table->string('adresse_livraison');

    $table->enum('statut_commande', [
        'en_attente',
        'en_preparation',
        'en_livraison',
        'livree'
    ])->default('en_preparation');

    $table->timestamp('date_commande')->nullable();
    $table->timestamp('date_depart_livraison')->nullable();
    $table->timestamp('date_livree')->nullable();

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commandes');
    }
};



<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ligne_commandes', function (Blueprint $table) {  // Nom de table en anglais
            $table->id();

            $table->foreignId('commande_id')                    // commande_id → order_id
                  ->constrained('commandes')                    // table commandes → orders
                  ->cascadeOnDelete();

            $table->foreignId('plat_id')->nullable()         // plat_id → dish_id
                  ->constrained()->nullOnDelete();
                  
            $table->foreignId('plat_personnalise_id')->nullable()  // plat_personnalise_id → custom_dish_id
                  ->constrained()->nullOnDelete();

            $table->foreignId('variation_id')->nullable()    // Champ supplémentaire
                  ->constrained('variation_plats')           // variation_plats → dish_variations
                  ->nullOnDelete();

            $table->integer('quantity');                     // quantite → quantity
            $table->decimal('unit_price', 10, 2);            // prix_unitaire → unit_price
            $table->decimal('total_price', 10, 2);           // sous_total → total_price

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ligne_commandes');
    }
};


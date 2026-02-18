<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // COMMANDES
        Schema::table('commandes', function (Blueprint $table) {
            $table->index('created_at');
            $table->index('statut_commande');
            $table->index('user_id');
        });

        // PAIEMENTS
        Schema::table('paiements', function (Blueprint $table) {
            $table->index('created_at');
            $table->index('statut_paiement');
        });

        // LIGNE_COMMANDES
        Schema::table('ligne_commandes', function (Blueprint $table) {
            $table->index('plat_id');
        });

        // USERS
        Schema::table('users', function (Blueprint $table) {
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::table('commandes', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
            $table->dropIndex(['statut_commande']);
            $table->dropIndex(['user_id']);
        });

        Schema::table('paiements', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
            $table->dropIndex(['statut_paiement']);
        });

        Schema::table('ligne_commandes', function (Blueprint $table) {
            $table->dropIndex(['plat_id']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
        });
    }
};

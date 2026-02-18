<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
     public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Supprimer colonne type
            if (Schema::hasColumn('users', 'type')) {
                $table->dropColumn('type');
            }

            // Supprimer email_verified_at
            if (Schema::hasColumn('users', 'email_verified_at')) {
                $table->dropColumn('email_verified_at');
            }

            // Ajouter phone_verified_at si absent
            if (!Schema::hasColumn('users', 'phone_verified_at')) {
                $table->timestamp('phone_verified_at')->nullable()->after('phone');
            }

            // Rendre email nullable
            $table->string('email')->nullable()->change();

        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->enum('type', ['superadmin','admin','client'])->default('client');
            $table->timestamp('email_verified_at')->nullable();
            $table->dropColumn('phone_verified_at');
        });
    }
};

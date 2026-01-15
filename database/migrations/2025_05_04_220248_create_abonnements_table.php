<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('abonnements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Utilisateur qui souscrit
            $table->foreignId('subscription_offer_id')->constrained()->onDelete('cascade'); // Offre choisie
            $table->date('start_date'); // Date de début de l'abonnement
            $table->date('end_date'); // Date de fin de l'abonnement
            $table->enum('status', ['active', 'expired'])->default('active'); // Statut de l'abonnement
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('abonnements');
    }
};

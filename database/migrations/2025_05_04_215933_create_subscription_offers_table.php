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
        Schema::create('subscription_offers', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Titre de l'offre
            $table->integer('duration'); // Durée de l'abonnement en mois
            $table->decimal('price', 8, 2); // Prix de l'abonnement
            $table->timestamps(); // pour created_at et updated_at
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscription_offers');
    }
};

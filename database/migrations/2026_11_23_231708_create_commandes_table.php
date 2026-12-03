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
        $table->string('reference')->unique(); // Ex: DS-2026-0001
        $table->foreignId('client_id')->constrained('clients')->cascadeOnDelete();
        $table->unsignedInteger('montant_total');
        $table->enum('mode_paiement', ['livraison', 'wave']);
        $table->enum('statut', [
            'en_attente',
            'confirmee',
            'en_livraison',
            'livree',
            'annulee'
        ])->default('en_attente');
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

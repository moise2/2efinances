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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Titre de la notification
            $table->text('message'); // Message détaillé
            $table->enum('type', ['event', 'international_day', 'special_message']); // Type de notification
            $table->string('image_url')->nullable(); // URL de l'image (si disponible)
            $table->date('start_date'); // Date de début
            $table->date('end_date'); // Date de fin
            $table->boolean('is_active')->default(true); // Statut actif/inactif
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};

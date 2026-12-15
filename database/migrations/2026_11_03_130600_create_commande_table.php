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
        Schema::create('commande', function (Blueprint $table) {
            $table->bigIncrements("id_commande",30);
            $table->date("date_commande");
            $table->unsignedBigInteger("total_commande")->default(0);
            $table->enum("statut_commande",["EN_ATTENTE","CONFIRMEE","ANNULEE"])->default("EN_ATTENTE");
            $table->unsignedBigInteger("id_user");
            $table->foreign("id_user")->references("id_user")->on("user")->onDelete("cascade");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commande');
    }
};

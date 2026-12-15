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
        Schema::create('produits', function (Blueprint $table) {
            $table->bigIncrements("id_produits");
            $table->string("label_produits",128);
            $table->text("description_produits");
            $table->enum("type_produits",["OEUF","POULET","NUTRITION","DECHET"])->default("POULET");
            $table->unsignedInteger("quantite_produits")->default(0);
            $table->decimal("prix_produits",10,2);
            $table->unsignedBigInteger("id_user");
            $table->unsignedBigInteger("id_bloc");
            $table->foreign("id_user")->references("id_user")->on("user")->onDelete("cascade");
            $table->foreign("id_bloc")->references("id_bloc")->on("bloc")->onDelete("cascade");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produits');
    }
};

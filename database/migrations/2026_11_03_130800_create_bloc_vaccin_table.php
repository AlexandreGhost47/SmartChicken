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
        Schema::create('bloc_vaccin', function (Blueprint $table) {
            $table->unsignedBigInteger("id_bloc");
            $table->unsignedBigInteger("id_vaccin");
            $table->foreign("id_bloc")->references("id_bloc")->on("bloc")->onDelete("cascade");
            $table->foreign("id_vaccin")->references("id_vaccin")->on("vaccin")->onDelete("cascade");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bloc_vaccin');
    }
};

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
        Schema::create('apartments_users', function (Blueprint $table) {
            $table->integer('apartment_id');
            $table->integer('user_id');
            $table->decimal('share')->comments('Participación de usuario en la propiedad.');
            $table->timestamps();

            $table->unique(['apartment_id','user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('apartments_users');
    }
};

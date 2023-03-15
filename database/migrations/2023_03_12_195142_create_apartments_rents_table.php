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
        Schema::create('apartments_rents', function (Blueprint $table) {
            $table->id();
            $table->integer('apartment_id')->length(11)->unsigned();
            $table->integer('year');
            $table->tinyInteger('month');
            $table->decimal('yearly', 6, 2 )->nullable();
            $table->decimal('monthly', 6, 2 );
            $table->timestamps();

            $table->unique(['year','month','apartment_id']);
 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('apartments_rents');
    }
};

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
        Schema::create('bill_detalls', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('bill_user_id');
            $table->string('caption', 512);
            $table->decimal('qty',10,2)->default(1);
            $table->decimal('price',10,2);
            $table->decimal('tax_rate',10,2);
            $table->decimal('tax',10,2);
            $table->decimal('amount',12,2);
            $table->timestamps();

            $table->foreign('bill_user_id')->references('id')->on('bill_users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bill_detalls');
    }
};

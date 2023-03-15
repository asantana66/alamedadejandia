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
        Schema::create('billing_info_users', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id')->unsigned();
            $table->bigInteger('tax_id')->unsigned()->default(3);
            $table->string('tax_identification_code', 12);
            $table->string('address', 512);
            $table->string('iban', 25);
            $table->bigInteger('counter')->default(1);
            $table->bigInteger('vat_id')->unsigned()->default(3);
            $table->bigInteger('withholdings_id')->unsigned()->default(1);
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('vat_id')->references('id')->on('vats');
            $table->foreign('withholdings_id')->references('id')->on('withholdings');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('billing_info_users');
    }
};

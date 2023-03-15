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
        Schema::create('bill_users', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('emitter_id')->unsigned();
            $table->bigInteger('client_id')->unsigned()->default(2);
            $table->date('date');
            $table->string('doc_num', 50);
            $table->string('tax_identification_code', 12);
            $table->string('address', 512);
            $table->decimal('taxable_base', 8, 2);
            $table->decimal('taxs', 7, 2);
            $table->decimal('withholding_coefficient', 7, 2);
            $table->decimal('withholding', 7, 2);
            $table->decimal('amount', 8, 2);
            $table->timestamps();

            $table->foreign('emitter_id')->references('id')->on('users');
            $table->foreign('client_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bill_users');
    }
};

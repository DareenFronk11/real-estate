<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('transaction_date')->nullable();
            $table->string('transaction_type')->nullable();
            $table->string('transaction_status')->nullable(); 
            $table->unsignedBigInteger('final_price')->nullable();  
            $table->unsignedBigInteger('user_id'); 
            $table->unsignedBigInteger('city_id'); 
            $table->unsignedBigInteger('property_id'); 
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('city_id')->references('id')->on('cities')->onDelete('cascade'); 
            $table->foreign('property_id')->references('id')->on('properties')->onDelete('cascade'); 
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('transactions');
    }
};

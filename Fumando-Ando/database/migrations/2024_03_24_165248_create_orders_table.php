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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Assuming this is user's name
            $table->string('email');
            $table->string('address');
            $table->string('phone');
            $table->string('status');
            $table->string('delivery_option');
            $table->date('expected_delivery_date');
            $table->date('delivered_on')->nullable();
            $table->float('price');
            $table->string('repeat');
            $table->timestamps();
        });        
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders');
    }
};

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
        Schema::create('machines_models', function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->text("description");
            $table->string("image")->nullable();
            $table->integer("max_capacity_prods");
            $table->float("rent_price", 8, 2);
            $table->boolean("is_active")->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *s
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('machines_models');
    }
};

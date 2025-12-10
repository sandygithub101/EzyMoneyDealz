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
        
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('desc_short');
            $table->string('long_short');
            $table->string('price');
            $table->string('min_payment');
            $table->string('commision_type');
            $table->string('commision_amount');
            $table->string('type_of_service');
            $table->string('service_type');
            $table->string('royalty_amount');
            $table->string('royalty_type');
            $table->string('period_city');
            $table->string('document');
            $table->rememberToken();
            $table->timestamps();
            $table->string('slug')->nullable();
            $table->integer('deleted')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('services');
    }
};

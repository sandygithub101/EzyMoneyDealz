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
        Schema::create('spExpert', function (Blueprint $table) {
            $table->id();
            $table->string('fname');
            $table->string('lname');
            $table->string('email')->unique;
            $table->string('phone_number');
            $table->string('business_name');
            $table->string('business_email');
            $table->string('business_phone_number');
            $table->string('sp_type');
            $table->string('full_address');
            $table->string('country');
            $table->string('state');
            $table->string('city');
            $table->string('servicable_pincode');
            $table->string('support_doc');
            $table->string('service_different');
            $table->string('referal_services');
            $table->string('offered_services')->nullable();
            $table->integer('deleted')->default(0);
            $table->rememberToken();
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
        Schema::dropIfExists('spExpert');
    }
};

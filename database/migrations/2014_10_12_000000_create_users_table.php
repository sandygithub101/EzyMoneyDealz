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

        Schema::create('users', function (Blueprint $table) {

            $table->id();

            $table->string('name');

            $table->string('email')->unique();
            $table->string('phone')->nullable();
            
            $table->timestamp('email_verified_at')->nullable();

            $table->string('password');
            $table->string('referral_id')->nullable();
            $table->string('referral_code')->nullable();
            $table->string('service_type')->nullable();
            $table->string('service')->nullable();
            $table->tinyInteger('type')->default(0);


            $table->string('fname')->nullable();
            $table->string('lname')->nullable();
            // $table->string('email')->unique;
            // $table->string('phone_number');
            $table->string('business_name')->nullable();
            $table->string('business_email')->nullable();
            $table->string('business_phone_number')->nullable();
            // $table->string('sp_type');
            $table->string('full_address')->nullable();
            $table->string('country')->nullable();
            $table->string('state')->nullable();
            $table->string('city')->nullable();
            $table->string('servicable_pincode')->nullable();
            $table->string('support_doc')->nullable();
            $table->string('service_different')->nullable();
            $table->string('referal_services')->nullable();
            $table->string('offered_services')->nullable();
            // $table->string('offered_services')->nullable();


            /* Users: 0=>User, 1=>Admin, 2=>Manager */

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

        Schema::dropIfExists('users');

    }

};
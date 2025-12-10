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
        Schema::create('transaction_histories', function (Blueprint $table) {
            $table->id();
            $table->string('transcation_id')->nullable();
            $table->string('status')->nullable();
            $table->string('amount');
            $table->string('bank_ref_num');
            $table->string('bankcode');
            $table->string('error');
            $table->string('error_Message');
            $table->string('card_id');
            $table->string('user_id')->nullable();
            $table->string('service_id')->nullable();
            $table->string('post');
            $table->string('date')->nullable();
            $table->string('time')->nullable();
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
        Schema::dropIfExists('transaction_histories');
    }
};

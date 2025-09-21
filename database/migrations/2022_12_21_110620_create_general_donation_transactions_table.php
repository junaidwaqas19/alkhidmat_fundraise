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
        Schema::create('general_donation_transactions', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('region_id');
            $table->string('first_name', 50);
            $table->string('last_name', 50);
            $table->string('email', 190);
            $table->string('phone', 14);
            $table->string('address', 190);
            $table->string('city', 100);
            $table->string('country', 190);
            $table->string('message', 190);
            $table->string('order_id', 50);
            $table->string('session_id', 60);
            $table->longText('cart');
            $table->decimal('total',10,4);
            $table->tinyInteger('status');
            $table->string('success_indicator', 40);
            $table->string('receipt', 40);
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
        Schema::dropIfExists('general_donation_transactions');
    }
};

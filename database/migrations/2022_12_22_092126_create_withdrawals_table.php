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
        Schema::create('withdrawals', function (Blueprint $table) {
            $table->id();
            $table->integer('method_id',10)->unsigned();
            $table->integer('user_id',10)->unsigned();
            $table->bigInteger('campaign_id',20)->unsigned();
            $table->decimal('amount', 18, 8);
            $table->string('currency',40);
            $table->decimal('rate', 18,8);
            $table->decimal('charge', 18, 8);
            $table->string('trx', 40);
            $table->decimal('final_amount', 18, 8)->default(0.00000000);
            $table->decimal('after_charge', 18, 8)->nullable()->default();
            $table->text('withdraw_information')->nullable()->default('text');
            $table->tinyInteger('status')->comments('1=>success, 2=>pending, 3=>cancel, 4=>processing, 5=>completed,');
            $table->string('feedback', 100)->nullable()->default('null');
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
        Schema::dropIfExists('withdrawals');
    }
};

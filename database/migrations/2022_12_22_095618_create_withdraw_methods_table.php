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
        Schema::create('withdraw_methods', function (Blueprint $table) {
            $table->id();
            $table->string('name', 191)->nullable()->default('NULL');
            $table->string('image', 191)->nullable()->default('NULL');
            $table->decimal('min_limit', 18,8)->nullable()->default('NULL');
            $table->decimal('max_limit', 18,8)->default(0.00000000);
            $table->string('delay', 191)->nullable()->default('NULL');
            $table->decimal('fixed_charge', 18, 8)->nullable()->default('NULL');
            $table->decimal('rate', 18, 8)->nullable()->default('NULL');
            $table->decimal('percent_charge', 5, 2)->nullable()->default('NULL');
            $table->string('currency', 20)->nullable()->default('NULL');
            $table->text('user_data')->nullable()->default('Null');
            $table->text('description')->nullable()->default('Null');
            $table->tinyInteger('status')->default(1);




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
        Schema::dropIfExists('withdraw_methods');
    }
};

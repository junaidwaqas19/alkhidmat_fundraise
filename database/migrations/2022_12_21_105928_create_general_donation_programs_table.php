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
        Schema::create('general_donation_programs', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('region_id')->unsigned();
            $table->string('name');
            $table->decimal('price', 10, 2);
            $table->tinyInteger('status');
            $table->string('icon',190);
            $table->string('unit', 50);
            $table->string('placeholder', 50);
            $table->string('month_placeholder', 50);
            $table->string('title', 50);
            $table->decimal('factor', 10, 4);
            $table->tinyInteger('enable_monthly');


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
        Schema::dropIfExists('general_donation_programs');
    }
};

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
        Schema::create('gateways', function (Blueprint $table) {
            $table->id();
            $table->integer('code')->nullable();
            $table->string('alias', 191)->defualt('null');
            $table->string('image', 191)->nullable()->default('yes');
            $table->string('name', 191)->default('no');
            $table->tinyInteger('status')->default(1);
            $table->text('parameters')->nullable()->default('yes');
            $table->text('supported_currencies')->nullable()->default('Yes');
            $table->tinyInteger('crypto')->default(0);
            $table->text('extra')->nullable();
            $table->text('description')->nullable();
            $table->text('input_form')->nullable();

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
        Schema::dropIfExists('gateways');
    }
};

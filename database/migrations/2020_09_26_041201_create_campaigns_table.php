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
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id',20)->nullable();
            $table->bigInteger('category_id',20);
            $table->bigInteger('region_id',20);
            $table->string('title')->nullable()->default('text');
            $table->text('description')->nullable()->default('text');
            $table->integer('goal',11);
            $table->timestamp('deadline')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->string('image');
            $table->string('video');
            $table->longText('faq_title')->nullable();
            $table->longText('faq_answer')->nullable();
            $table->longText('update_title')->nullable();
            $table->longText('update_description')->nullable();
            $table->longText('update_date')->nullable();
            $table->tinyInteger('approval')->default(0);
            $table->tinyInteger('featured')->default(0);
            $table->tinyInteger('complete_status')->default(0);
            $table->tinyInteger('expired')->default(0);
            $table->tinyInteger('rejected')->default(0);
            $table->string('reject_reason');
            $table->tinyInteger('stop_status');
            $table->string('slug');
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
        Schema::dropIfExists('campaigns');
    }
};

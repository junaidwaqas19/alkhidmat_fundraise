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
        Schema::create('extend_campaigns', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id',20)->nullable();
            $table->bigInteger('category_id',20);
            $table->bigInteger('region_id',20);
            $table->bigInteger('campaign_id');
            $table->string('title')->nullable()->default('null');
            $table->text('description')->nullable()->default('null');
            $table->integer('goal',11);
            $table->timestamp('deadline')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->string('image')->nullable();
            $table->string('image_prof')->nullable();
            // $table->longText('faq_title');
            // $table->longText('faq_answer');
            // $table->longText('update_title');
            // $table->longText('update_description');
            // $table->longText('update_date');
            $table->tinyInteger('approval')->default(0);
            // $table->tinyInteger('featured')->default(0);
            // $table->tinyInteger('complete_status')->default(0);
            // $table->tinyInteger('expired')->default(0);
            $table->tinyInteger('rejected')->default(0);
            // $table->string('reject_reason');
            // $table->tinyInteger('stop_status');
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
        Schema::dropIfExists('extend_campaigns');
    }
};

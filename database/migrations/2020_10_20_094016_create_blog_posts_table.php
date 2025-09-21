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
        Schema::create('blog_posts', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('blogger_id')->unsigned();
            $table->bigInteger('category_id')->unsigned();
            $table->tinyInteger('status');
            $table->string('title');
            $table->string('image');
            $table->text('details');
            $table->string('short_description');
            $table->string('slug');
            $table->integer('view');
            $table->timestamps();

            $table->foreign('blogger_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('blog_posts');
    }
};

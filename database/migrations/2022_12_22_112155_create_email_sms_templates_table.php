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
        Schema::create('email_sms_templates', function (Blueprint $table) {
            $table->id();
            $table->string('act', 191);
            $table->string('name', 191);
            $table->string('subj', 191);
            $table->text('email_body')->nullable()->default('Null');
            $table->text('sms_body')->nullable()->default('Null');
            $table->text('shortcodes');
            $table->tinyInteger('email_status',4)->default(1);
            $table->tinyInteger('shortcodes',4)->default(1);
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
        Schema::dropIfExists('email_sms_templates');
    }
};

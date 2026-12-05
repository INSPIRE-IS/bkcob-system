<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNotificationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->bigIncrements('note_id');
            $table->string('title');
            $table->string('sub_title');
            $table->string('n_date');
            $table->string('n_time')->nullable();
            $table->string('message');
            $table->string('iconName')->nullable();
            $table->char('iconImage', 16)->charset('binary')->nullable();
            $table->string('addName')->nullable();
            $table->char('addImage',16)->charset('binary')->nullable();
            $table->string('url_link')->nullable();
            $table->boolean('send_rsvp')->default(0);
            $table->foreignId('g_id')->references('g_id')->on('fcm_group');
            $table->string('created_by');
            $table->softDeletes();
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
        Schema::dropIfExists('notifications');
    }
}

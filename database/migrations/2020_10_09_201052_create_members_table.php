<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMembersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('members', function (Blueprint $table) {
            $table->bigIncrements('mem_id');
            $table->string('bid');//foreignId('bid')->references('bid')->on('business');
            $table->string('mem_code')->nullable();
            $table->foreignId('role_id')->references('cr_id')->on('contact_role');
            $table->string('title')->nullable();
            $table->string('initial_name')->nullable();
            $table->string('surname')->nullable();
            $table->string('password')->nullable();
            $table->string('salt')->nullable();
            $table->string('position')->nullable();
            $table->string('email')->nullable();
            $table->string('telephone')->nullable();
            $table->string('cell')->nullable();
            $table->string('oneId')->nullable();
            $table->string('fireToken')->nullable();
            $table->string('active')->default(1);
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
        Schema::dropIfExists('members');
    }
}

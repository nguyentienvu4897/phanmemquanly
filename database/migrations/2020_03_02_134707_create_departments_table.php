<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDepartmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('status');
            $table->string('name');
            $table->string('code')->nullable();
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->string('email')->nullable();
            $table->string('fax')->nullable();
            $table->string('hotline')->nullable();
            $table->string('telephone')->nullable();
            $table->string('fanpage')->nullable();
            $table->string('skype')->nullable();
            $table->string('zalo')->nullable();
            $table->string('geolocation')->nullable();
            $table->string('image')->nullable();
            $table->string('background')->nullable();
            $table->string('image_intro')->nullable();
            $table->string('layout_background')->nullable();
            $table->integer('position')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->foreign('created_by')->references('id')->on('employees');
            $table->foreign('updated_by')->references('id')->on('employees');
            $table->foreign('branch_id')->references('id')->on('branchs');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('departments');
    }
}

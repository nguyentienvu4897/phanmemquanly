<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateImplementDepartmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('implement_departments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('contractable_type');
            $table->unsignedBigInteger('contractable_id');
            $table->unsignedBigInteger('department_id');
            $table->string('department_name');
            $table->boolean('is_main')->default(false);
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
        Schema::dropIfExists('implement_departments');
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDeviceErrorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('device_errors', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->text('name');
            $table->decimal('recipe_work_norm', 9, 2)->nullable();
            $table->text('description');
            $table->text('reason');
            $table->text('solution');
            $table->integer('created_by');
            $table->integer('updated_by');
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
        Schema::dropIfExists('device_errors');
    }
}

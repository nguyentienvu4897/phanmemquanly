<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccountingPrepickCancelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('accounting_prepick_cancels', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code');
            $table->tinyInteger('status')->nullable();
            $table->integer('employee_id');
            $table->integer('created_by');
            $table->integer('updated_by');
            $table->integer('company_id');
            $table->string('note')->nullable();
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
        Schema::dropIfExists('accounting_prepick_cancels');
    }
}

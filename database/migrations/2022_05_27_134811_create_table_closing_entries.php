<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableClosingEntries extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('closing_entries', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code');
            $table->string('year');
            $table->dateTime('to_date');
            $table->dateTime('date_accounting');
            $table->text('note')->nullable();
            $table->float('sum_money_debt', 16, 2)->default(0);
            $table->bigInteger('created_by');
            $table->bigInteger('updated_by');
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
        Schema::dropIfExists('closing_entries');
    }
}

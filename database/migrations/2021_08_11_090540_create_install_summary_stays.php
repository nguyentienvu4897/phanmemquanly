<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInstallSummaryStays extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('install_summary_stays', function (Blueprint $table) {
            $table->bigIncrements('id');

			$table->unsignedBigInteger('parent_id');
			$table->foreign('parent_id')->references('id')->on('install_summaries');
			$table->unsignedBigInteger('employee_id');
			$table->foreign('employee_id')->references('id')->on('employees');

			$table->date('from_date');
			$table->date('to_date');
			$table->decimal('qty', 10, 2);
			$table->decimal('night_qty', 10, 2);
			$table->decimal('price', 16, 2);
			$table->decimal('total_price', 16, 2);
			$table->boolean('has_ticket');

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
        Schema::dropIfExists('install_summary_stays');
    }
}

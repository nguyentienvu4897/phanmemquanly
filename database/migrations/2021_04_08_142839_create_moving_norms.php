<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMovingNorms extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('moving_norms', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('company_id');
            $table->foreign('company_id')->references('id')->on('companies');

            $table->decimal('coefficient', 10, 2);
            $table->decimal('suburban_salary', 16, 2);
            $table->decimal('move_support', 16, 2);
            $table->decimal('hotel_support_ticket_1', 16, 2);
            $table->decimal('hotel_support_ticket_2', 16, 2);
            $table->decimal('hotel_support_no_ticket_1', 16, 2);
            $table->decimal('hotel_support_no_ticket_2', 16, 2);
            $table->decimal('fuel_support', 16, 2);
            $table->decimal('non_contracting_price', 16, 2);
            $table->decimal('t7_support', 16, 2);
            $table->decimal('cn_support', 16, 2);

            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id')->on('employees');
            $table->foreign('updated_by')->references('id')->on('employees');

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
        Schema::dropIfExists('moving_norms');
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillIncomeDetail extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_income_details', function (Blueprint $table) {
            $table->integer('objectable_id')->nullable()->change();
            $table->string('objectable_type')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bill_income_details', function (Blueprint $table) {
            $table->integer('objectable_id');
            $table->string('objectable_type');
        });
    }
}

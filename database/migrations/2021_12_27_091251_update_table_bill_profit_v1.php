<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillProfitV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_profits', function (Blueprint $table) {
            $table->integer('type_calculate_interest')->nullable();
            $table->string('type_calculate_interest_name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bill_profits', function (Blueprint $table) {
            $table->dropColumn('type_calculate_interest');
            $table->dropColumn('type_calculate_interest_name');
        });
    }
}

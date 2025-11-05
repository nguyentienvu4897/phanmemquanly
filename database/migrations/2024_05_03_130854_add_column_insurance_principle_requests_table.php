<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnInsurancePrincipleRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('insurance_principle_requests', function (Blueprint $table) {
            $table->bigInteger('invoice2_id')->nullable();
            $table->bigInteger('buy_contract2_id')->nullable();
            $table->date('invoice2_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('insurance_principle_requests', function (Blueprint $table) {
            $table->dropColumn('invoice2_id');
            $table->dropColumn('buy_contract2_id');
            $table->dropColumn('invoice2_date');
        });
    }
}

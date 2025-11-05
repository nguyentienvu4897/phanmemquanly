<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableContractStateDeliveries extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contract_state_deliveries', function (Blueprint $table) {
            $table->integer('contract_process_payment_id')->nullable()->change();
            $table->tinyInteger('state');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('contract_state_deliveries', function (Blueprint $table) {
            $table->integer('contract_process_payment_id')->change();
            $table->dropColumn('state');
        });
    }
}

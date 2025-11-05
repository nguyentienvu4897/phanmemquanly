<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyAmountPercentInContractProcessPayments extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contract_process_payments', function (Blueprint $table) {
            $table->decimal('amount_percent', 5, 2)->nullable(false)->change();
            $table->renameColumn('amount_percent', 'percent');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('contract_process_payments', function (Blueprint $table) {
            $table->renameColumn('percent', 'amount_percent');
        });
    }
}

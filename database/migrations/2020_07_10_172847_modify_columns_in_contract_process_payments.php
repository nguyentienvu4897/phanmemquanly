<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyColumnsInContractProcessPayments extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contract_process_payments', function (Blueprint $table) {
            $table->date('deadline')->nullable()->change();
            $table->string('payment_note');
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
            $table->date('deadline')->nullable(false)->change();
            $table->dropColumn('payment_note');
        });
    }
}

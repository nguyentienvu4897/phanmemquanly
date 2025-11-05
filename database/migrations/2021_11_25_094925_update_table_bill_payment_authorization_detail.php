<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillPaymentAuthorizationDetail extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_payment_authorization_details', function (Blueprint $table) {
            $table->renameColumn('contract_id', 'contractable_id');
            $table->string('contractable_type')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bill_payment_authorization_details', function (Blueprint $table) {
            $table->renameColumn('contractable_id', 'contract_id');
            $table->dropColumn('contractable_type');
        });
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillPaymentDetailV4 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_payment_details', function (Blueprint $table) {
            $table->renameColumn('contract_id', 'contractable_id');
            $table->string('contractable_type')->nullable();
            $table->string('supplier_name')->nullable()->after('supplier_code');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bill_payment_details', function (Blueprint $table) {
            $table->renameColumn('contractable_id', 'contract_id');
            $table->dropColumn('contractable_type');
            $table->dropColumn('supplier_name');
        });
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillPaymentDetailV5 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_payment_details', function (Blueprint $table) {
            $table->integer('type_contract_import')->nullable();
            $table->integer('contractable_id')->nullable()->change();
            $table->string('contract_code')->nullable()->change();
            $table->string('contractable_type')->nullable()->change();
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
            $table->dropColumn('type_contract_import');
            $table->integer('contractable_id')->change();
            $table->string('contract_code')->change();
            $table->string('contractable_type')->change();
        });
    }
}

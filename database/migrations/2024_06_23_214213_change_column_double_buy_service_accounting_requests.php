<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeColumnDoubleBuyServiceAccountingRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('buy_service_accounting_requests', function (Blueprint $table) {
            $table->decimal('insurance_fee', 16, 2)->nullable()->change();
            $table->decimal('insurance_vat_percent', 16, 2)->nullable()->change();
            $table->decimal('insurance_vat_money', 16, 2)->nullable()->change();
            $table->decimal('deductible_level', 16, 2)->nullable()->change();
            $table->decimal('total_insurance_number', 16, 2)->nullable()->change();
            $table->decimal('total_before_tax', 16, 2)->nullable()->change();
            $table->decimal('total_after_tax', 16, 2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('buy_service_accounting_requests', function (Blueprint $table) {
            $table->float('insurance_fee', 16, 2)->nullable()->change();
            $table->float('insurance_vat_percent', 16, 2)->nullable()->change();
            $table->float('insurance_vat_money', 16, 2)->nullable()->change();
            $table->float('deductible_level', 16, 2)->nullable()->change();
            $table->float('total_insurance_number', 16, 2)->nullable()->change();
        });
    }
}

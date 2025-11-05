<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsPaymentToFirmContractsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('firm_contracts', function (Blueprint $table) {
            $table->decimal('credit_limit', 16)->nullable()->default(0)->after('valid_approve_document');
            $table->unsignedMediumInteger('payment_method')->nullable()->after('credit_limit');
            $table->unsignedMediumInteger('duration_payment_day')->nullable()->after('payment_method');
            $table->unsignedMediumInteger('payment_slow_limit')->nullable()->after('duration_payment_day');
            $table->longText('payment_method_content')->nullable()->after('payment_slow_limit');
            $table->boolean('need_install')->nullable()->change();
            $table->boolean('has_invoice')->nullable()->change();
        });

        Schema::table('firm_contract_costs', function (Blueprint $table) {
            $table->decimal('allocated_price', 16)->nullable()->default(0)->after('price');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('firm_contracts', function (Blueprint $table) {
            $table->dropColumn('credit_limit');
            $table->dropColumn('payment_method');
            $table->dropColumn('duration_payment_day');
            $table->dropColumn('payment_slow_limit');
            $table->dropColumn('payment_method_content');
        });

        Schema::table('firm_contract_costs', function (Blueprint $table) {
            $table->dropColumn('allocated_price');
        });
    }
}

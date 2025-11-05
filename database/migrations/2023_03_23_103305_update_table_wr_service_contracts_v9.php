<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableWrServiceContractsV9 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_service_contracts', function (Blueprint $table) {
            $table->string('customer_code')->nullable()->after('customer_name');
            $table->string('customer_tax_code')->nullable()->after('customer_code');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_service_contracts', function (Blueprint $table) {
            $table->dropColumn('customer_code');
            $table->dropColumn('customer_tax_code');
        });
    }
}

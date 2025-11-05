<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCustomerColumnsToServiceContracts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('service_contracts', function (Blueprint $table) {
			$table->string('gara_name')->nullable();
			$table->string('customer_mobile')->nullable();
			$table->string('customer_short_name')->nullable();
			$table->string('customer_fax')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('service_contracts', function (Blueprint $table) {
            $table->dropColumn('gara_name');
			$table->dropColumn('customer_mobile');
			$table->dropColumn('customer_short_name');
			$table->dropColumn('customer_fax');
        });
    }
}

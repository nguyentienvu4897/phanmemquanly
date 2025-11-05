<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldExtraPriceToContractProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contract_products', function (Blueprint $table) {
            $table->decimal('extra_price', 16)->nullable()->default(0)->after('total_amount');
        });

        Schema::table('root_contract_products', function (Blueprint $table) {
            $table->decimal('extra_price', 16)->nullable()->default(0)->after('total_amount');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('contract_products', function (Blueprint $table) {
            $table->dropColumn('extra_price');
        });

        Schema::table('root_contract_products', function (Blueprint $table) {
            $table->dropColumn('extra_price');
        });
    }
}

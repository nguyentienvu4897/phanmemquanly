<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddContractQtyToProductPrepickRequestDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_prepick_request_details', function (Blueprint $table) {
            $table->decimal('contract_qty', 16, 4);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_prepick_request_details', function (Blueprint $table) {
            $table->dropColumn('contract_qty');
        });
    }
}

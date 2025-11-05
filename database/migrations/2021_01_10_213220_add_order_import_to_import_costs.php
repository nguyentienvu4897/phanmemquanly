<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOrderImportToImportCosts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('import_costs', function (Blueprint $table) {
            $table->boolean('calculate_tax')->default(1);
            $table->unsignedBigInteger('order_import_request_id')->nullable();
            $table->foreign('order_import_request_id')->references('id')->on('order_import_requests');
            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->foreign('supplier_id')->references('id')->on('suppliers');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('import_costs', function (Blueprint $table) {
            $table->dropForeign(['order_import_request_id']);
            $table->dropColumn('order_import_request_id');
            $table->dropForeign(['supplier_id']);
            $table->dropColumn('supplier_id');
            $table->dropColumn('calculate_tax');
        });
    }
}

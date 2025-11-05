<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnSerialToWrServiceQuotationExtendProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_service_quotation_extend_products', function (Blueprint $table) {
            $table->integer('serial_id')->nullable()->after('serial');
            $table->boolean('add_serial')->nullable()->after('serial_id');
            $table->integer('supplier_id')->nullable()->after('product_id');
        });

        Schema::table('wr_service_contract_extend_products', function (Blueprint $table) {
            $table->integer('serial_id')->nullable()->after('serial');
            $table->boolean('add_serial')->nullable()->after('serial_id');
            $table->integer('supplier_id')->nullable()->after('product_id');
        });

        Schema::table('wr_assign_task_extend_products', function (Blueprint $table) {
            $table->integer('serial_id')->nullable()->after('serial');
            $table->boolean('add_serial')->nullable()->after('serial_id');
            $table->integer('supplier_id')->nullable()->after('product_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_service_quotation_extend_products', function (Blueprint $table) {
            //
        });
    }
}

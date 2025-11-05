<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableProductTransfer extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_transfers', function (Blueprint $table) {
            if (Schema::hasColumn('product_transfers', 'warehouse_transfer_id')) {
                $table->dropForeign(['warehouse_transfer_id']);
                $table->dropColumn('warehouse_transfer_id');
            }
            if (Schema::hasColumn('product_transfers', 'product_export_request_id')) {
                $table->dropForeign(['product_export_request_id']);
                $table->dropColumn('product_export_request_id');
            }
            if (Schema::hasColumn('product_transfers', 'from_warehouse_id')) {
                $table->dropForeign(['from_warehouse_id']);
                $table->dropColumn('from_warehouse_id');
            }
            if (Schema::hasColumn('product_transfers', 'to_warehouse_id')) {
                $table->dropForeign(['to_warehouse_id']);
                $table->dropColumn('to_warehouse_id');
            }
            if (Schema::hasColumn('product_transfers', 'employee_created_request_id')) {
                $table->dropForeign(['employee_created_request_id']);
                $table->dropColumn('employee_created_request_id');
            }
            $table->bigInteger('warehouse_id');
            $table->bigInteger('acc_warehouse_export_id');
            $table->bigInteger('acc_warehouse_import_id');
            $table->tinyInteger('status');
            $table->text('attachments')->nullable();
        });

        Schema::table('product_transfer_details', function (Blueprint $table) {
            if (Schema::hasColumn('product_transfer_details', 'price')) {
                $table->dropColumn('price');
            }
            $table->float('amount_export_price', 16, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_transfers', function (Blueprint $table) {
            $table->dropColumn('warehouse_id');
            $table->dropColumn('acc_warehouse_export_id');
            $table->dropColumn('acc_warehouse_import_id');
            $table->dropColumn('attachments');
            $table->dropColumn('status');
        });

        Schema::table('product_transfer_details', function (Blueprint $table) {
            $table->dropColumn('amount_export_price');
        });
    }
}

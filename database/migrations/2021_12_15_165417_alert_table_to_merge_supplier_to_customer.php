<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlertTableToMergeSupplierToCustomer extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('supplier_banks', function (Blueprint $table) {
            $table->dropForeign(['supplier_id']);
        });

        Schema::table('supplier_contacts', function (Blueprint $table) {
            $table->dropForeign(['supplier_id']);
        });

        Schema::table('supplier_deputies', function (Blueprint $table) {
            $table->dropForeign(['supplier_id']);
        });

        Schema::table('supplier_has_groups', function (Blueprint $table) {
            $table->dropForeign(['supplier_id']);
        });

        Schema::table('supplier_histories', function (Blueprint $table) {
            $table->dropForeign(['supplier_id']);
        });

        Schema::table('supplier_versions', function (Blueprint $table) {
            $table->dropForeign(['supplier_id']);
        });

        Schema::table('product_suppliers', function (Blueprint $table) {
            $table->dropForeign(['supplier_id']);
        });

        Schema::table('tmp_product_suppliers', function (Blueprint $table) {
            $table->dropForeign(['supplier_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {

    }
}

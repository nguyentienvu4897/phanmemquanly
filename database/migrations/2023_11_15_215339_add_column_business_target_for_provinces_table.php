<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnBusinessTargetForProvincesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('business_target_for_provinces', function (Blueprint $table) {
            $table->decimal('before_corporate_product_customer_number', 16, 2)->nullable();
            $table->decimal('before_corporate_product_quantity_value', 16, 2)->nullable();
            $table->decimal('before_corporate_service_customer_number', 16, 2)->nullable();
            $table->decimal('before_corporate_service_quantity_value', 16, 2)->nullable();
            $table->decimal('before_external_product_customer_number', 16, 2)->nullable();
            $table->decimal('before_external_product_quantity_value', 16, 2)->nullable();
            $table->decimal('before_external_service_customer_number', 16, 2)->nullable();
            $table->decimal('before_external_service_quantity_value', 16, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('business_target_for_provinces', function (Blueprint $table) {
            $table->dropColumn('before_corporate_product_customer_number');
            $table->dropColumn('before_corporate_product_quantity_value');
            $table->dropColumn('before_corporate_service_customer_number');
            $table->dropColumn('before_corporate_service_quantity_value');
            $table->dropColumn('before_external_product_customer_number');
            $table->dropColumn('before_external_product_quantity_value');
            $table->dropColumn('before_external_service_customer_number');
            $table->dropColumn('before_external_service_quantity_value');
        });
    }
}

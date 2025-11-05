<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveVcInProductExports extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_exports', function (Blueprint $table) {
            $table->dropForeign(['vehicle_id']);
            $table->dropColumn('vehicle_id');
            $table->dropForeign(['vehicle_owner_id']);
            $table->dropColumn('vehicle_owner_id');
            $table->dropForeign(['vehicle_company_id']);
            $table->dropColumn('vehicle_company_id');

            $table->dropColumn('delivery_payment_status');
            $table->dropColumn('delivery_tax_included');
            $table->dropColumn('driver_cost');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_exports', function (Blueprint $table) {
            $table->unsignedBigInteger('vehicle_id')->nullable();
            $table->foreign('vehicle_id')->references('id')->on('vehicles');
            $table->unsignedBigInteger('vehicle_owner_id')->nullable();
            $table->foreign('vehicle_owner_id')->references('id')->on('suppliers');
            $table->unsignedBigInteger('vehicle_company_id')->nullable();
            $table->foreign('vehicle_company_id')->references('id')->on('companies');

            $table->integer('delivery_tax_included')->default(1);
            $table->boolean('delivery_tax_included')->nullable();
            $table->decimal('driver_cost', 16, 2)->nullable();
        });
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDeliveryTaxToProductExports extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_exports', function (Blueprint $table) {
            $table->decimal('delivery_tax', 16, 2)->nullable();
            $table->decimal('driver_cost', 16, 2)->nullable();
            $table->integer('total_packages')->nullable();
            $table->decimal('loading_cost', 16, 2)->nullable();
            $table->string('loading_note')->nullable();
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
            $table->dropColumn('delivery_tax');
            $table->dropColumn('driver_cost');
            $table->dropColumn('total_packages');
            $table->dropColumn('loading_cost');
            $table->dropColumn('loading_note');
        });
    }
}

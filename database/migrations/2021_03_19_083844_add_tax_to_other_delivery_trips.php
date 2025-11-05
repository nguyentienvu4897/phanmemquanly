<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTaxToOtherDeliveryTrips extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('other_delivery_trips', function (Blueprint $table) {
            $table->boolean('delivery_tax_included')->default(false);
            $table->decimal('delivery_tax')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('other_delivery_trips', function (Blueprint $table) {
            $table->dropColumn('delivery_tax_included');
            $table->dropColumn('delivery_tax');
        });
    }
}

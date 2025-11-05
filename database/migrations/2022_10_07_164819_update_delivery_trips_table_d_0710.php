<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateDeliveryTripsTableD0710 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('delivery_trips', function (Blueprint $table) {
            $table->decimal('km_additional', 12, 2)->nullable();
            $table->decimal('price_additional', 16, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('delivery_trips', function (Blueprint $table) {
            $table->dropColumn('km_additional', 12, 2);
            $table->dropColumn('price_additional', 16, 2);
        });
    }
}

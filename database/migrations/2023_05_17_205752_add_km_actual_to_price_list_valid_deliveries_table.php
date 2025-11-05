<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddKmActualToPriceListValidDeliveriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('price_list_valid_deliveries', function (Blueprint $table) {
            $table->integer('km_actual')->after('date_valid_from');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('price_list_valid_deliveries', function (Blueprint $table) {
            $table->dropColumn('km_actual');
        });
    }
}

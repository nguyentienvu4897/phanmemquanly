<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateDeliveryQuotationsTableD11523 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('delivery_quotations', function (Blueprint $table) {
            $table->dateTime('date_valid_from')->after('code');
            $table->dateTime('date_valid_to')->after('date_valid_from');
            $table->integer('price_list_valid_id')->after('date_valid_to')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('delivery_quotations', function (Blueprint $table) {
            $table->dropColumn('date_valid_from');
            $table->dropColumn('date_valid_to');
            $table->dropColumn('price_list_valid_id');
        });
    }
}

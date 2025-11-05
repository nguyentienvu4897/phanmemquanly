<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateBuyContract2FastDeliveryCustomersV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('buy_contract2_fast_delivery_customers', function (Blueprint $table) {
            $table->tinyInteger('status')->default(0);
            $table->text('note')->nullable();
            $table->text('acc_attachment')->nullable();
            $table->bigInteger('updated_by')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('buy_contract2_fast_delivery_customers', function (Blueprint $table) {
            $table->dropColumn('status');
            $table->dropColumn('note');
            $table->dropColumn('acc_attachment');
            $table->dropColumn('updated_by');

        });
    }
}

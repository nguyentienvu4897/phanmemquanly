<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToWarrantyPaymentRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warranty_payment_requests', function (Blueprint $table) {
            $table->integer('type')->nullable()->comment('loại chi');
            $table->integer('type_payment')->nullable()->comment('hinh thức thanh toán');
            $table->integer('type_money_id')->nullable()->comment('loại tiền');
            $table->float('exchange_rate', 16,2)->nullable()->comment('Tỷ giá');
            $table->text('reason')->nullable()->comment('Lý do chi');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warranty_payment_requests', function (Blueprint $table) {
            $table->dropColumn('type');
            $table->dropColumn('type_payment');
            $table->dropColumn('type_money_id');
            $table->dropColumn('exchange_rate');
            $table->dropColumn('reason');
        });
    }
}

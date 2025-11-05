<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldProductArrivedNotifiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_arrived_notifies', function (Blueprint $table) {
            $table->integer('supplier_id')->nullable()->change();
            $table->string('supplier_name')->nullable()->change();
            $table->string('currency')->nullable()->change();
            $table->decimal('total_cost', 16)->nullable()->change();
            $table->decimal('vat_cost', 16)->nullable()->change();
            $table->decimal('payed_cost', 16)->nullable()->change();
            $table->integer('vat_percent')->nullable()->change();
            $table->date('expected_time')->nullable();
            $table->unsignedBigInteger('warehouse_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_arrived_notifies', function (Blueprint $table) {
            $table->dropColumn('expected_time');
        });
    }
}

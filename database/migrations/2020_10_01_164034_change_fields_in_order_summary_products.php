<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeFieldsInOrderSummaryProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_summary_products', function (Blueprint $table) {
            $table->decimal('qty', 12, 2)->change();
            $table->decimal('addition', 12, 2)->change();
            $table->decimal('total_qty', 12, 2)->change();
            $table->decimal('reduction', 12, 2)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_summary_products', function (Blueprint $table) {
            $table->integer('qty')->change();
            $table->integer('addition')->change();
            $table->integer('total_qty')->change();
            $table->integer('reduction')->change();
        });
    }
}

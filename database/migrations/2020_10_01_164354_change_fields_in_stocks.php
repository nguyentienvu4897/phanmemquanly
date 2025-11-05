<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeFieldsInStocks extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('stocks', function (Blueprint $table) {
            $table->decimal('total_qty', 12, 2)->change();
            $table->decimal('prepick_qty', 12, 2)->change();
            $table->decimal('accounting_qty', 12, 2)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('stocks', function (Blueprint $table) {
            $table->integer('total_qty')->change();
            $table->integer('prepick_qty')->change();
            $table->integer('accounting_qty')->change();
        });
    }
}

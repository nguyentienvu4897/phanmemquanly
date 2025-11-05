<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateQtyStock extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('stocks', function (Blueprint $table) {
            $table->float('accounting_qty', 16, 2)->default(0)->change();
        });
        Schema::table('accounting_stocks', function (Blueprint $table) {
            $table->float('qty', 16, 2)->default(0)->change();
        });

        Schema::table('beginning_accounting_stocks', function (Blueprint $table) {
            $table->float('qty', 16, 2)->default(0)->change();
            $table->float('import_qty', 16, 2)->default(0)->change();
        });

        Schema::table('beginning_stocks', function (Blueprint $table) {
            $table->dropColumn('total_price');
            $table->dropColumn('import_price');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {

    }
}

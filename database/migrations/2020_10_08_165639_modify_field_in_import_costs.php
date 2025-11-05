<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyFieldInImportCosts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('import_costs', function (Blueprint $table) {
            $table->dropColumn('currency_type');
            $table->string('currency')->default('VNĐ');
            $table->decimal('exchange_rate', 10, 4);
            $table->dropColumn('sum_field');
            $table->dropColumn('index');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('import_costs', function (Blueprint $table) {
            $table->integer('currency_type');
            $table->dropColumn('currency');
            $table->dropColumn('exchange_rate');
            $table->string('sum_field');
            $table->integer('index');
        });
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldTotalBeforeAdjustmentToFirmContractsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('firm_contracts', function (Blueprint $table) {
            $table->decimal('total_before_adjustment', 16)->after('total_after_vat')->default(0);
            $table->decimal('total_after_adjustment', 16)->after('total_before_adjustment')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('firm_contracts', function (Blueprint $table) {
            $table->dropColumn('total_before_adjustment');
            $table->dropColumn('total_after_adjustment');
        });
    }
}

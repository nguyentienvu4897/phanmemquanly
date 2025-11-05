<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableProductExportV2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_exports', function (Blueprint $table) {
            $table->float('vat_percent_inland_cost', 12, 2)->nullable()->comment('phan tram vat cp nội địa');
            $table->float('sum_inland_cost_before_vat', 16, 2)->nullable()->comment('chi phi noi dia truoc vat');
            $table->float('sum_inland_cost_after_vat', 16, 2)->nullable()->comment('chi phi noi dia sau vat');
            $table->float('vat_inland_cost', 16, 2)->nullable()->nullable('gia tri vat chi phi noi dia');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_exports', function (Blueprint $table) {
            $table->dropColumn('vat_percent_inland_cost');
            $table->dropColumn('sum_inland_cost_before_vat');
            $table->dropColumn('sum_inland_cost_after_vat');
            $table->dropColumn('vat_inland_cost');
        });
    }
}

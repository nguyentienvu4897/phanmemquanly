<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableProductExportRequestAddTotalIncomeMoney extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_export_requests', function (Blueprint $table) {
            $table->float('total_income_money', 16, 2)->nullable()->comment('tong so tien thu cua phieu');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_export_requests', function (Blueprint $table) {
            $table->dropColumn('total_income_money');
        });
    }
}

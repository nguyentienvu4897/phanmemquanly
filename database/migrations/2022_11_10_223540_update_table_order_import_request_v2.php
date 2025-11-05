<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableOrderImportRequestV2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_import_requests', function (Blueprint $table) {
            $table->float('total_amount_import_tax', 16, 2)->default(0);
            $table->float('total_amount_environment_tax', 16, 2)->default(0);
            $table->float('total_vat_cost', 16, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_import_requests', function (Blueprint $table) {
            $table->dropColumn('total_amount_import_tax');
            $table->dropColumn('total_amount_environment_tax');
            $table->dropColumn('total_vat_cost');
        });
    }
}

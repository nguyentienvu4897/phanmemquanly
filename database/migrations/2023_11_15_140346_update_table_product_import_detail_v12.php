<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableProductImportDetailV12 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_import_details', function (Blueprint $table) {
            $table->float('amount_after_vat', 16, 2)->default(0);
            $table->float('pick_up_cost', 16, 2)->default(0);
            $table->float('foreign_cost_not_tax', 16, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_import_details', function (Blueprint $table) {
            $table->dropColumn('amount_after_vat');
            $table->dropColumn('pick_up_cost');
            $table->dropColumn('foreign_cost_not_tax');
        });
    }
}

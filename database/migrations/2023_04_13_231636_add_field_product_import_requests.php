<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldProductImportRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_import_requests', function (Blueprint $table) {
            $table->float('total_inland_sum_qty', 16, 2)->default(0);
            $table->float('total_inland_cost', 16, 2)->default(0);
            $table->float('total_inland_sum_vat', 16, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_import_requests', function (Blueprint $table) {
            $table->dropColumn('total_inland_sum_qty');
            $table->dropColumn('total_inland_cost');
            $table->dropColumn('total_inland_sum_vat');
        });
    }
}

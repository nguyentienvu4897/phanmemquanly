<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableProductExportRequestV2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_export_requests', function (Blueprint $table) {
            $table->float('sum_amount', 16, 2)->nullable()->comment('thanh tien gia niem yet');
            $table->float('sum_amount_allocated', 16, 2)->nullable()->comment('thanh tien ban truoc vat');
            $table->float('sum_amount_allocated_after_vat', 16, 2)->nullable()->comment('thanh tien ban sau vat');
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
            $table->dropColumn('sum_amount');
            $table->dropColumn('sum_amount_allocated');
            $table->dropColumn('sum_amount_allocated_after_vat');
        });
    }
}

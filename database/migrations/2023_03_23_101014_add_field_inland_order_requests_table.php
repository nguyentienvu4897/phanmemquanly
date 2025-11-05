<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldInlandOrderRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inland_order_requests', function (Blueprint $table) {
            $table->decimal('total_cost', 16)->nullable()->after('note')->comment('Tổng tiền hàng');
            $table->decimal('vat_cost', 16)->nullable()->after('total_cost')->comment('Thuế VAT');
            $table->decimal('cost_after_vat', 16)->nullable()->after('vat_cost')->comment('Tiền hàng sau thuế');
            $table->decimal('vat_percent', 16)->nullable()->after('cost_after_vat')->comment('Tiền thuế');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inland_order_requests', function (Blueprint $table) {
            $table->dropColumn('total_cost');
            $table->dropColumn('vat_cost');
            $table->dropColumn('cost_after_vat');
            $table->dropColumn('vat_percent');
        });
    }
}

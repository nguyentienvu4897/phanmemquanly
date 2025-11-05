<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableFirmContractTabProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('firm_contract_tab_products', function (Blueprint $table) {
            $table->float('price_type_coefficient', 12, 2)->comment('hệ số quy đổi giá bán')->default(0);
            $table->float('product_type_coefficient', 12, 2)->comment('hệ số quy đổi hàng hóa theo tính chất')->default(0);
            $table->float('net_price', 16, 2)->after('price_with_extra')->comment('Giá net')->default(0);
            $table->float('standard_price', 16, 2)->after('price_with_extra')->comment('Giá tiêu chuẩn')->default(0);
        });

        Schema::table('firm_contract_costs', function (Blueprint $table) {
            $table->float('price_type_coefficient', 12, 2)->comment('hệ số quy đổi giá bán')->default(0);
            $table->float('product_type_coefficient', 12, 2)->comment('hệ số quy đổi hàng hóa theo tính chất')->default(0);
            $table->float('net_price', 16, 2)->after('price')->comment('Giá net')->default(0);
            $table->float('standard_price', 16, 2)->after('price')->comment('Giá tiêu chuẩn')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('firm_contract_tab_products', function (Blueprint $table) {
            $table->dropColumn('price_type_coefficient');
            $table->dropColumn('product_type_coefficient');
            $table->dropColumn('net_price');
            $table->dropColumn('standard_price');
        });

        Schema::table('firm_contract_costs', function (Blueprint $table) {
            $table->dropColumn('price_type_coefficient');
            $table->dropColumn('product_type_coefficient');
            $table->dropColumn('net_price');
            $table->dropColumn('standard_price');
        });
    }
}

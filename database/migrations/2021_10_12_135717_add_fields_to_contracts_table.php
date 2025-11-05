<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToContractsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->unsignedInteger('total_products_additional_count')->nullable()->comment('Số lượng hàng hóa bổ sung');
            $table->unsignedBigInteger('total_products_additional_amount')->nullable()->comment('Giá trị hàng hóa bổ sung');
            $table->unsignedInteger('total_products_adjust_increase_count')->nullable()->comment('Số lượng hàng hóa Doanh số vượt trội');
            $table->unsignedBigInteger('total_products_adjust_increase_amount')->nullable()->comment('Tổng giá trị điều chỉnh tăng');
            $table->unsignedInteger('total_products_adjust_reduce_count')->nullable()->comment('Số lượng hàng hóa điều chỉnh giảm giá');
            $table->unsignedBigInteger('total_products_adjust_reduce_amount')->nullable()->comment('Tổng giá trị điều chỉnh giảm');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->dropColumn('total_products_additional_count');
            $table->dropColumn('total_products_additional_amount');
            $table->dropColumn('total_products_adjust_increase_count');
            $table->dropColumn('total_products_adjust_increase_amount');
            $table->dropColumn('total_products_adjust_reduce_count');
            $table->dropColumn('total_products_adjust_reduce_amount');
        });
    }
}

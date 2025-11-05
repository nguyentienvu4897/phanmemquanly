<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class ChangeQtyColumnTypeToStocksSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Schema::table('accounting_stock_logs', function (Blueprint $table) {
            $table->decimal('qty_before', 12, 2)->unsigned()->change();
            $table->decimal('qty_after', 12, 2)->unsigned()->change();
        });

        Schema::table('accounting_stocks', function (Blueprint $table) {
            $table->decimal('qty', 10, 2)->unsigned()->change();
        });

        Schema::table('beginning_accounting_stocks', function (Blueprint $table) {
            $table->double('qty')->unsigned()->change();
            $table->double('import_qty')->unsigned()->change();
        });

        Schema::table('beginning_stocks', function (Blueprint $table) {
            $table->decimal('qty', 12, 2)->unsigned()->change();
            $table->decimal('import_qty', 12, 2)->unsigned()->change();
        });

        Schema::table('stock_logs', function (Blueprint $table) {
            $table->decimal('qty_before', 12, 2)->unsigned()->change();
            $table->decimal('qty_after', 12, 2)->unsigned()->change();
        });

        Schema::table('stock_of_companies', function (Blueprint $table) {
            $table->double('qty', 16, 2)->unsigned()->change();
        });

        Schema::table('stock_position_detail_logs', function (Blueprint $table) {
            $table->decimal('qty_before', 12, 2)->unsigned()->change();
            $table->decimal('qty_after', 12, 2)->unsigned()->change();
        });

        Schema::table('stock_position_details', function (Blueprint $table) {
            $table->decimal('qty', 12, 2)->unsigned()->change();
        });

        Schema::table('stock_position_logs', function (Blueprint $table) {
            $table->decimal('qty_before', 12, 2)->unsigned()->change();
            $table->decimal('qty_after', 12, 2)->unsigned()->change();
        });

        Schema::table('stock_position_of_companies', function (Blueprint $table) {
            $table->double('qty', 16, 2)->unsigned()->change();
        });

        Schema::table('stock_positions', function (Blueprint $table) {
            $table->decimal('qty', 12, 2)->unsigned()->change();
        });

        Schema::table('stocks', function (Blueprint $table) {
            $table->decimal('total_qty', 12, 2)->unsigned()->change();
            $table->double('accounting_qty')->unsigned()->change();
        });
    }
}

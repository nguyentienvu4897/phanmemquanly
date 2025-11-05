<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableArrangeGoodsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('arrange_goods', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('type_name');
            $table->float('weight', 16, 1)->default(0)->unsigned();
            $table->float('price', 16, 2)->default(0)->unsigned();
            $table->float('company_price', 16, 2)->default(0)->unsigned();
            $table->unsignedInteger('status')->default(0);
            $table->unsignedInteger('company_id')->nullable();
            $table->unsignedBigInteger('department_id')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });

        Schema::create('warehouse_import_export_arrange_deliveries', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('type');
            $table->text('type_name');
            $table->unsignedBigInteger('parent_id');
            $table->unsignedBigInteger('request_id');
            $table->unsignedBigInteger('rent_type');
            $table->text('rent_type_name');
            $table->unsignedBigInteger('arrange_type');
            $table->text('arrange_type_name');
            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->float('weight', 16, 1)->default(0)->unsigned();
            $table->float('price', 16, 2)->default(0)->unsigned();
            $table->float('total_money', 16, 2)->default(0)->unsigned();
            $table->float('vat', 16, 2)->default(0)->unsigned();
            $table->timestamps();
        });

        Schema::create('product_import_export_arrange_deliveries', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('type');
            $table->text('type_name');
            $table->unsignedBigInteger('parent_id');
            $table->unsignedBigInteger('request_id');
            $table->unsignedBigInteger('rent_type');
            $table->text('rent_type_name');
            $table->unsignedBigInteger('arrange_type');
            $table->text('arrange_type_name');
            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->float('weight', 16, 1)->default(0)->unsigned();
            $table->float('price', 16, 2)->default(0)->unsigned();
            $table->float('total_money', 16, 2)->default(0)->unsigned();
            $table->float('vat', 16, 2)->default(0)->unsigned();
            $table->unsignedBigInteger('account');
            $table->text('account_name');
            $table->unsignedBigInteger('work')->nullable();
            $table->text('work_name')->nullable();
            $table->unsignedBigInteger('cost_debt')->nullable();
            $table->text('cost_debt_name')->nullable();

            $table->timestamps();
        });

        Schema::create('warehouse_import_export_arrange_delivery_executors', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('parent_id');
            $table->unsignedBigInteger('warehouse_import_export_arrange_delivery_id');
            $table->unsignedBigInteger('employee_id');
            $table->text('employee_name');
            $table->float('employee_price', 16, 2)->default(0)->unsigned();
            $table->timestamps();
        });

        Schema::create('product_import_export_arrange_delivery_executors', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('parent_id');
            $table->unsignedBigInteger('product_import_export_arrange_delivery_id');
            $table->unsignedBigInteger('employee_id');
            $table->text('employee_name');
            $table->float('employee_price', 16, 2)->default(0)->unsigned();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('arrange_goods');
        Schema::dropIfExists('warehouse_import_export_arrange_deliveries');
        Schema::dropIfExists('product_import_export_arrange_deliveries');
        Schema::dropIfExists('warehouse_import_export_arrange_delivery_executors');
        Schema::dropIfExists('product_import_export_arrange_delivery_executors');
    }
}

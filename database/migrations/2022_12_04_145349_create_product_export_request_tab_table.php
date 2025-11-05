<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductExportRequestTabTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_export_requests', function (Blueprint $table) {
            $table->decimal('firm_tab_vat_percent', 5)->default(0);
        });

        Schema::create('product_export_request_tabs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('parent_id');
            $table->unsignedBigInteger('firm_contract_id');
            $table->unsignedBigInteger('firm_contract_tab_id');
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('product_export_request_tab_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('parent_id');
            $table->unsignedBigInteger('product_export_request_id');
            $table->unsignedBigInteger('firm_contract_id');
            $table->unsignedBigInteger('firm_contract_tab_id');
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('unit_id')->nullable();
            $table->boolean('need_export')->default(true);
            $table->decimal('qty', 10)->default(0);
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
        Schema::table('product_export_requests', function (Blueprint $table) {
            $table->dropColumn('firm_tab_vat_percent');
        });
        Schema::dropIfExists('product_export_request_tabs');
        Schema::dropIfExists('product_export_request_tab_products');
    }
}

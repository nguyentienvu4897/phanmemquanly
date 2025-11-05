<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductInfosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_infos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->tinyInteger('status');
            $table->string('product_type')->nullable();
            $table->string('model_old')->nullable();
            $table->string('old_barcode')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('code');
            $table->string('name');
            $table->integer('guarantee')->nullable();
            $table->string('guarantee_type')->nullable();
            $table->integer('brand_id');
            $table->integer('manufacture_id');
            $table->integer('origin_id');
            $table->integer('group_id')->nullable();
            $table->string('avatar')->nullable();
            $table->text('short_description')->nullable();
            $table->text('product_attributes')->nullable();
            $table->text('special_feature')->nullable();
            $table->string('comment_temp')->nullable();
            $table->decimal('norm',6,3)->nullable();
            $table->integer('created_by');
            $table->integer('updated_by')->nullable();
            $table->text('comment')->nullable();
            $table->integer('tmp_product_id')->nullable();
            $table->tinyInteger('promotion');
            $table->text('note')->nullable();
            $table->string('product_cate')->nullable();
            $table->integer('model_id')->nullable();
            $table->integer('barcode_id')->nullable();
            $table->string('english_name')->nullable();
            $table->string('customs_name')->nullable();
            $table->string('hs_code')->nullable();
            $table->decimal('import_tax',6,2)->nullable();
            $table->decimal('min_buy_qty',12,2)->nullable();
            $table->text('standard_accessories')->nullable();
            $table->decimal('min_stock_qty',12,2);
            $table->string('barcode')->nullable();
            $table->tinyInteger('need_environment_tax');
            $table->decimal('environment_tax_coefficient',8,2);
            $table->integer('company_id')->nullable();
            $table->decimal('rate_liquidation',5,2)->nullable();
            $table->decimal('size',16,2)->nullable();
            $table->string('common_name')->nullable();
            $table->decimal('vat_percent',5,2)->nullable();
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
        Schema::dropIfExists('product_infos');
    }
}

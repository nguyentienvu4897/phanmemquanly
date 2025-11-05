<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToQuotationProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('quotation_products', function (Blueprint $table) {
           $table->string('product_type')->nullable();
           $table->string('barcode')->nullable();
           $table->string('serial_number')->nullable();
           $table->string('code')->nullable();
           $table->string('avatar')->nullable();

           $table->text('product_videos')->nullable();
           $table->text('product_galleries')->nullable();
           $table->text('product_categories')->nullable();

           $table->unsignedBigInteger('brand_id')->nullable();
           $table->unsignedBigInteger('manufacture_id')->nullable();
           $table->unsignedBigInteger('origin_id')->nullable();
           $table->unsignedBigInteger('group_id')->nullable();
           $table->decimal('norm', 6, 3)->nullable();

           $table->foreign('brand_id')->references('id')->on('brands');
           $table->foreign('manufacture_id')->references('id')->on('manufactures');
           $table->foreign('origin_id')->references('id')->on('origins');
           $table->foreign('group_id')->references('id')->on('groups');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('quotation_products', function (Blueprint $table) {
            $table->dropForeign(['brand_id']);
            $table->dropForeign(['manufacture_id']);
            $table->dropForeign(['origin_id']);
            $table->dropForeign(['group_id']);
            $table->dropColumn('product_type');
            $table->dropColumn('barcode');
            $table->dropColumn('serial_number');
            $table->dropColumn('code');
            $table->dropColumn('avatar');

            $table->dropColumn('product_videos');
            $table->dropColumn('product_galleries');
            $table->dropColumn('product_categories');

            $table->dropColumn('brand_id');
            $table->dropColumn('manufacture_id');
            $table->dropColumn('origin_id');
            $table->dropColumn('group_id');
            $table->dropColumn('norm');

        });
    }
}

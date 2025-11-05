<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableProductImportDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_import_details', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id')->references('id')->on('product_imports');
            $table->unsignedBigInteger('lot_id');
            $table->foreign('lot_id')->references('id')->on('warehouse_import_lots');
            $table->decimal('supplier_price', 16, 2);
            $table->decimal('import_tax', 16, 2)->nullable();
            $table->decimal('exchanged_price', 16, 2);
            $table->decimal('other_costs', 16, 2);
            $table->decimal('import_price', 16, 2);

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
        Schema::dropIfExists('product_import_details');
    }
}

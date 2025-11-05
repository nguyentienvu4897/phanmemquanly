<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductInfoHasInstallAccessoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_info_has_install_accessories', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('base_product_id');
            $table->integer('product_id');
            $table->decimal('qty',12,2);
            $table->integer('unit_id');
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
        Schema::dropIfExists('product_info_has_install_accessories');
    }
}

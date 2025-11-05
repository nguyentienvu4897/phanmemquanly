<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateExternalEquipmentsTableV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('external_equipments', function (Blueprint $table) {
            $table->string('product_no_sale_name')->nullable();
            $table->integer('product_equivalent_id')->nullable();
            $table->integer('supplier_id')->nullable()->change();
            $table->string('used_place')->nullable()->change();
            $table->integer('used_time')->nullable()->change();
            $table->integer('status')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}

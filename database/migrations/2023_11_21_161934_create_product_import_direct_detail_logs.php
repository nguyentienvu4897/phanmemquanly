<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductImportDirectDetailLogs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_import_direct_detail_logs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('product_import_direct_detail_id');
            $table->decimal('qty_before', 12, 2);
            $table->decimal('change', 12, 2);
            $table->decimal('qty_after', 12, 2);
            $table->unsignedBigInteger('objectable_id')->nullable();
            $table->string('objectable_type')->nullable();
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
        Schema::dropIfExists('product_import_direct_detail_logs');
    }
}

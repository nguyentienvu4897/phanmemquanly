<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTargetDevelopProductDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('target_develop_product_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('parent_id');
            $table->bigInteger('product_id');
            $table->string('product_name');
            $table->string('product_code');
            $table->bigInteger('unit_id');
            $table->string('unit_name');
            $table->float('qty', 12, 2)->default(0);
            $table->float('min_revenue', 12, 2)->default(0);
            $table->float('coefficient', 12, 2)->default(0);
            $table->bigInteger('department_id');
            $table->tinyInteger('quarter_1')->default(0);
            $table->tinyInteger('quarter_2')->default(0);
            $table->tinyInteger('quarter_3')->default(0);
            $table->tinyInteger('quarter_4')->default(0);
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
        Schema::dropIfExists('target_develop_product_details');
    }
}

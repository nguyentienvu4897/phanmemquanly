<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRevenueCollectionAgenciesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('revenue_collection_agencies', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('revenue_unit_id');
            $table->string('revenue_unit_code');
            $table->string('revenue_unit_name');
            $table->unsignedBigInteger('treasury_id');
            $table->string('treasury_code');
            $table->string('treasury_name');
            $table->tinyInteger('status');
            $table->bigInteger('created_by')->nullable();
            $table->bigInteger('updated_by')->nullable();
            $table->bigInteger('company_id')->nullable();
            $table->bigInteger('department_id')->nullable();
            $table->bigInteger('part_id')->nullable();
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
        Schema::dropIfExists('revenue_collection_agencies');
    }
}

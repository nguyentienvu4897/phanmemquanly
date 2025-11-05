<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssignDepartmentBrandsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('assign_department_brands', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('assign_department_ballot_id')->nullable();
            $table->bigInteger('brand_id')->nullable();
            $table->string('brand_name')->nullable();
            $table->timestamps(); // Tự động thêm created_at và updated_at
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('assign_department_brands');
    }
}

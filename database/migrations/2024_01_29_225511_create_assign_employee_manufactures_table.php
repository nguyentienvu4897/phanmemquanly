<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssignEmployeeManufacturesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('assign_employee_manufactures', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('assign_employee_ballot_id')->nullable();
            $table->bigInteger('assign_employee_brand_id')->nullable();
            $table->bigInteger('brand_id')->nullable(); // ID của hãng
            $table->bigInteger('manufactures_id')->nullable(); // ID của nhà sản xuất
            $table->string('manufactures_name')->nullable(); // Tên của nhà sản xuất
            $table->bigInteger('brand_employee_id')->nullable(); // ID của nhân viên đại diện cho hãng
            $table->string('brand_employee_name')->nullable(); // Tên của nhân viên đại diện cho hãng
            $table->bigInteger('buy_employee_id')->nullable(); // ID của nhân viên mua hàng cho hãng
            $table->string('buy_employee_name')->nullable(); // Tên của nhân viên mua hàng cho hãng
            $table->bigInteger('brand_department_id')->nullable();
            $table->bigInteger('buy_department_id')->nullable();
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
        Schema::dropIfExists('assign_employee_manufactures');
    }
}

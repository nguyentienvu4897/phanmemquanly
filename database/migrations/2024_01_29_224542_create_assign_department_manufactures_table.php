<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssignDepartmentManufacturesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('assign_department_manufactures', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('assign_department_ballot_id')->nullable();
            $table->bigInteger('assign_department_brand_id')->nullable();
            $table->bigInteger('brand_id')->nullable(); // ID của hãng
            $table->bigInteger('manufactures_id')->nullable(); // ID của nhà sản xuất
            $table->string('manufactures_name')->nullable(); // Tên của nhà sản xuất
            $table->bigInteger('brand_department_id')->nullable(); // ID của phòng đại diện cho hãng
            $table->string('brand_department_name')->nullable(); // Tên của phòng đại diện cho hãng
            $table->bigInteger('buy_department_id')->nullable(); // ID của phòng mua hàng cho hãng
            $table->string('buy_department_name')->nullable(); // Tên của phòng mua hàng cho hãng
            $table->timestamps(); // Thời điểm tạo và cập nhật bản ghi (created_at và updated_at)
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('assign_department_manufactures');
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssignHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('assign_histories', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('brand_id');
            $table->bigInteger('manufactures_id');
            $table->bigInteger('brand_department_id')->nullable(); // ID của phòng đại diện cho hãng
            $table->bigInteger('buy_department_id')->nullable(); // ID của phòng mua hàng cho hãng
            $table->bigInteger('brand_employee_id')->nullable(); // ID của nhân viên phòng đại diện cho hãng
            $table->bigInteger('buy_employee_id')->nullable(); // ID của nhân viên phòng mua hàng cho hãng
            $table->date('date_from')->nullable(); // Thời gian bắt đầu phân công
            $table->date('date_to')->nullable(); // Thời gian kết thúc phân công (nếu là null, sẽ lấy thời gian hiện tại)
            $table->tinyInteger('department_type')->nullable(); // Loại phòng ban (0: Giá trị ban đầu, 1: Đổi thương hiệu, 2: Đổi hãng, 3: Đổi cả 2)
            $table->tinyInteger('employee_type')->nullable(); // Loại nhân viên (0: Giá trị ban đầu, 1: Đổi thương hiệu, 2: Đổi hãng, 3: Đổi cả 2)
            $table->bigInteger('created_by')->nullable(); // Người tạo bản ghi
            $table->bigInteger('updated_by')->nullable(); // Người cập nhật bản ghi
            $table->date('employee_date_from')->nullable(); // Thời gian bắt đầu phân công nhân viên
            $table->date('employee_date_to')->nullable(); // Thời gian kết thúc phân công nhân viên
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
        Schema::dropIfExists('assign_histories');
    }
}

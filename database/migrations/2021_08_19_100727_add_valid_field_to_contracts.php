<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddValidFieldToContracts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->boolean('need_install')->default(0)->comment('Cần lắp đặt');
			$table->date('expect_install_date')->nullable()->comment('Thời gian dự kiến lắp đặt');

			$table->integer('ground_design_time_amount')->nullable()->comment('Số buổi khảo sát thiết kế mặt bằng');
			$table->date('ground_design_date')->nullable()->comment('Thời gian dự kiến khảo sát thiết kế mặt bằng');

			$table->integer('construction_supervision_time_amount')->nullable()->comment('Số buổi giám sát thi công nền móng');
			$table->date('construction_supervision_date')->nullable()->comment('Thời gian dự kiến giám sát thi công nền móng');

			$table->text('valid_note')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->dropColumn('need_install');
			$table->dropColumn('expect_install_date');
			$table->dropColumn('valid_note');
        });
    }
}

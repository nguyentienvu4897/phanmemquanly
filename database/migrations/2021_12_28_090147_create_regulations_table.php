<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRegulationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('regulations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('department_id');
            $table->unsignedSmallInteger('condition_type')->default(1)->comment('1: hàng hóa, 2 dịch vụ');
            $table->unsignedSmallInteger('condition_sale_type')->default(1)->comment('1: bán lẻ, 2: đại lý cấp 1, 3: đại lý cấp 2,....');
            $table->unsignedSmallInteger('condition_compare_operator')->default(1)->comment('1: lớn hơn, 2: lớn hơn hoặc bằng, 3: bằng,....');
            $table->string('condition_compare_type')->default('net_price')->comment('So sánh theo: giá net,...');
            $table->decimal('condition_compare_value_start', 5)->default(0)->comment('Giá trị so sánh từ');
            $table->decimal('condition_compare_value_end', 5)->default(0)->comment('Giá trị so sánh đến');
            $table->boolean('change_approver')->default(false);
            $table->decimal('month_percent', 5)->default(0)->comment('Giá trị hưởng theo tháng');
            $table->unsignedSmallInteger('month_type')->default(1);
            $table->decimal('after_commission_percent', 5)->default(0)->comment('Giá trị hưởng theo tháng');
            $table->unsignedSmallInteger('after_commission_type')->default(1);
            $table->longText('conditions_commissions')->nullable();
            $table->decimal('department_percent', 5)->default(0);
            $table->decimal('part_percent', 5)->default(0);
            $table->decimal('employee_percent', 5)->default(0);
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by');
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
        Schema::dropIfExists('regulations');
    }
}

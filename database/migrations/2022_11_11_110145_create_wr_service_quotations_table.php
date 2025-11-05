<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWrServiceQuotationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wr_service_quotations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('parent_id')->nullable();
            $table->bigInteger('warranty_repair_request_id');
            $table->bigInteger('warranty_repair_handle_request_id');
            $table->bigInteger('customer_contact_id');
            $table->string('code');
            $table->string('customer_address');
            $table->string('customer_contact_name');
            $table->string('customer_mobile');
            $table->string('customer_name');
            $table->string('customer_type');
            $table->text('footer');
            $table->string('note');
            $table->integer('quotation_term');
            $table->integer('type'); // 0: Phiếu cung cấp , 1: Chào giá, 2: Báo giá dịch vụ
            $table->integer('status'); // 0: Đang tạo , 1: Chờ báo giá, 2: Đã báo giá

            $table->unsignedBigInteger('company_id')->nullable();
            $table->unsignedBigInteger('department_id')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id')->on('employees');
            $table->foreign('updated_by')->references('id')->on('employees');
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
        Schema::dropIfExists('wr_service_quotations');
    }
}

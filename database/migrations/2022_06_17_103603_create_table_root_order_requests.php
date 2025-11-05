<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableRootOrderRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('root_order_requests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code');
            $table->tinyInteger('status')->default(1);
            $table->text('note')->nullable();
            $table->bigInteger('brand_id');
            $table->bigInteger('approver_id');
            $table->dateTime('approver_time')->nullable();
            $table->text('approver_comment')->nullable();
            $table->bigInteger('department_approver_id')->nullable();
            $table->dateTime('department_approver_time')->nullable();
            $table->bigInteger('created_by');
            $table->bigInteger('updated_by');
            $table->bigInteger('company_id');
            $table->bigInteger('department_id');
            $table->bigInteger('part_id');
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
        Schema::dropIfExists('root_order_requests');
    }
}

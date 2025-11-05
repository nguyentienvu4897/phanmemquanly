<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableSelfInventories extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('self_inventories', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('status');
            $table->string('code');
            $table->text('note')->nullable();
            $table->text('comment')->nullable();
            $table->text('attachments')->nullable();
            $table->date('inventory_date')->nullable();
            $table->bigInteger('approver_id')->nullable();
            $table->text('approver_comment')->nullable();
            $table->text('result_attachments')->nullable();
            $table->bigInteger('created_by');
            $table->bigInteger('updated_by')->nullable();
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
        Schema::dropIfExists('self_inventories');
    }
}
